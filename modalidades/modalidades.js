(() => {
    const pageName = document.querySelector("h1")?.textContent.trim() || "Modalidade";
    const favoriteKey = "arenaSportsFavorites";
    const getFavorites = () => JSON.parse(localStorage.getItem(favoriteKey) || "[]");
    const saveFavorites = favorites => localStorage.setItem(favoriteKey, JSON.stringify(favorites));

    const actions = document.createElement("div");
    actions.className = "modality-actions";
    actions.innerHTML = `<button type="button" class="modality-action favorite">☆ Favoritar</button>
        <button type="button" class="modality-action share">↗ Compartilhar</button>
        <button type="button" class="modality-action reading">◐ Modo leitura</button>`;
    document.querySelector(".hero-line")?.insertAdjacentElement("afterend", actions);

    const favorite = actions.querySelector(".favorite");
    const isFavorite = () => getFavorites().includes(pageName);
    const renderFavorite = () => { favorite.textContent = isFavorite() ? "★ Favoritado" : "☆ Favoritar"; favorite.classList.toggle("selected", isFavorite()); };
    favorite.addEventListener("click", () => {
        const favorites = getFavorites();
        const index = favorites.indexOf(pageName);
        index === -1 ? favorites.push(pageName) : favorites.splice(index, 1);
        saveFavorites(favorites);
        renderFavorite();
    });

    actions.querySelector(".share").addEventListener("click", async event => {
        const button = event.currentTarget;
        try {
            if (navigator.share) await navigator.share({ title: `${pageName} | Arena Sports`, url: location.href });
            else if (navigator.clipboard) { await navigator.clipboard.writeText(location.href); button.textContent = "✓ Link copiado"; setTimeout(() => button.textContent = "↗ Compartilhar", 1800); }
        } catch (error) { if (error.name !== "AbortError") button.textContent = "Não foi possível compartilhar"; }
    });

    actions.querySelector(".reading").addEventListener("click", event => {
        document.body.classList.toggle("reading-mode");
        event.currentTarget.textContent = document.body.classList.contains("reading-mode") ? "◑ Modo normal" : "◐ Modo leitura";
    });
    renderFavorite();
})();
