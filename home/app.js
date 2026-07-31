(() => {
    const API = "../api/index.php";
    const style = document.createElement("style");
    style.textContent = `.auth-actions{align-items:center;display:flex;gap:10px}.auth-button{background:var(--blue);border:0;border-radius:8px;color:#fff;cursor:pointer;font:inherit;font-size:.78rem;font-weight:800;padding:9px 13px}.auth-button.secondary{background:transparent;border:1px solid #49637e}.user-name{color:var(--cyan);font-size:.78rem;font-weight:800}.auth-form{display:grid;gap:13px;margin-top:20px}.auth-form label{color:var(--ink);display:grid;font-size:.78rem;font-weight:800;gap:5px}.auth-form input{border:1px solid var(--line);border-radius:8px;font:inherit;padding:11px}.auth-form button{background:var(--blue);border:0;border-radius:8px;color:#fff;cursor:pointer;font-weight:800;padding:12px}.auth-switch{color:var(--blue);cursor:pointer;font-size:.8rem;font-weight:800;text-align:center}.auth-message{border-radius:7px;font-size:.8rem;padding:8px}.auth-message.error{background:#fff0f0;color:#b42318}.auth-message.success{background:#e8fbf6;color:#087f5b}`;
    document.head.appendChild(style);

    const backdrop = document.createElement("div");
    backdrop.className = "modal-backdrop";
    backdrop.innerHTML = `<div class="modal" role="dialog" aria-modal="true" aria-labelledby="auth-title"><button class="modal-close" type="button" aria-label="Fechar">×</button><span class="modal-kicker">Arena Sports</span><h2 id="auth-title">Entrar na sua conta</h2><p class="auth-description">Salve suas modalidades favoritas e acompanhe tudo em um só lugar.</p><form class="auth-form"><label>E-mail<input name="email" type="email" autocomplete="email" required></label><label>Senha<input name="password" type="password" minlength="6" required></label><div class="auth-message" hidden></div><button type="submit">Entrar</button><a class="auth-switch" href="#">Ainda não tenho conta</a></form></div>`;
    document.body.appendChild(backdrop);

    const form = backdrop.querySelector("form");
    const message = form.querySelector(".auth-message");
    let registerMode = false;
    const showMessage = (text, type = "error") => { message.textContent = text; message.className = `auth-message ${type}`; message.hidden = false; };
    const request = async (action, data = {}) => {
        const response = await fetch(`${API}?action=${action}`, { method: "POST", headers: { "Content-Type": "application/json" }, credentials: "same-origin", body: JSON.stringify(data) });
        const result = await response.json();
        if (!response.ok) throw new Error(result.error || "Não foi possível concluir a operação.");
        return result;
    };
    const openAuth = () => { backdrop.classList.add("open"); form.elements.email.focus(); };
    const closeAuth = () => { backdrop.classList.remove("open"); form.reset(); message.hidden = true; };
    const switchMode = event => {
        event.preventDefault(); registerMode = !registerMode;
        backdrop.querySelector("#auth-title").textContent = registerMode ? "Criar conta" : "Entrar na sua conta";
        backdrop.querySelector(".auth-description").textContent = registerMode ? "Crie sua conta para personalizar sua experiência." : "Salve suas modalidades favoritas e acompanhe tudo em um só lugar.";
        form.querySelector("button[type=submit]").textContent = registerMode ? "Criar conta" : "Entrar";
        form.querySelector(".auth-switch").textContent = registerMode ? "Já tenho uma conta" : "Ainda não tenho conta";
        message.hidden = true;
    };

    form.addEventListener("submit", async event => {
        event.preventDefault();
        try {
            await request(registerMode ? "register" : "login", { email: form.elements.email.value, password: form.elements.password.value });
            closeAuth(); renderAuth();
        } catch (error) { showMessage(error.message); }
    });
    backdrop.querySelector(".auth-switch").addEventListener("click", switchMode);
    backdrop.querySelector(".modal-close").addEventListener("click", closeAuth);
    backdrop.addEventListener("click", event => { if (event.target === backdrop) closeAuth(); });
    document.addEventListener("keydown", event => { if (event.key === "Escape") closeAuth(); });

    async function renderAuth() {
        const topbar = document.querySelector(".topbar");
        const search = topbar.querySelector(".search");
        document.querySelector(".auth-actions")?.remove();
        let user = null;
        try { user = (await fetch(`${API}?action=session`, { credentials: "same-origin" })).json(); user = (await user).user; } catch (error) { console.warn("API indisponível", error); }
        const actions = document.createElement("div"); actions.className = "auth-actions";
        if (user) {
            actions.innerHTML = `<span class="user-name">Olá, ${user.email.split("@")[0]}</span><button class="auth-button secondary" type="button">Sair</button>`;
            actions.querySelector("button").addEventListener("click", async () => { await request("logout"); renderAuth(); });
        } else {
            actions.innerHTML = `<button class="auth-button" type="button">Entrar</button>`;
            actions.querySelector("button").addEventListener("click", openAuth);
        }
        topbar.insertBefore(actions, search);
    }
    renderAuth();
})();
