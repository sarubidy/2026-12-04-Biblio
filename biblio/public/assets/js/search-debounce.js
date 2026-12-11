document.addEventListener("DOMContentLoaded", () => {
  const DELAY = 400;
  const MIN_CHARS = 2; // en dessous, on ne lance rien (sauf champ vidé)

  document.querySelectorAll("form[data-live-search]").forEach((form) => {
    const input = form.querySelector('input[name="q"]');
    const target = document.querySelector(form.dataset.liveTarget || "#results");
    if (!input || !target) return;

    let timer = null;
    let controller = null;
    let lastQuery = input.value.trim();

    function buildUrl() {
      const params = new URLSearchParams(new FormData(form));
      params.delete("page"); // nouvelle recherche => page 1
      for (const [k, v] of [...params]) if (v === "") params.delete(k);
      const qs = params.toString();
      return form.action.split("?")[0] + (qs ? "?" + qs : "");
    }

    async function run() {
      const url = buildUrl();
      if (controller) controller.abort(); // ignore les réponses obsolètes
      controller = new AbortController();
      target.setAttribute("aria-busy", "true");
      target.style.opacity = "0.5";
      try {
        const res = await fetch(url, {
          signal: controller.signal,
          headers: { "X-Requested-With": "fetch" },
        });
        if (!res.ok) throw new Error(res.status);
        const doc = new DOMParser().parseFromString(await res.text(), "text/html");
        const fresh = doc.querySelector(form.dataset.liveTarget || "#results");
        if (!fresh) throw new Error("cible introuvable");
        target.innerHTML = fresh.innerHTML;
        history.replaceState(null, "", url);
        window.dispatchEvent(new Event("app:network-recovered"));
        return true;
      } catch (e) {
        if (e.name === "AbortError") return;
        if (e instanceof TypeError || !navigator.onLine) {
          window.dispatchEvent(new CustomEvent("app:network-error", { detail: { form, retry: run } }));
          return false;
        }
        form.submit(); // repli : rechargement classique
        return;
      } finally {
        target.removeAttribute("aria-busy");
        target.style.opacity = "";
      }
    }

    input.addEventListener("input", () => {
      clearTimeout(timer);
      const value = input.value.trim();
      if (value === lastQuery) return;
      if (value !== "" && value.length < MIN_CHARS) return;
      timer = setTimeout(() => {
        lastQuery = value;
        run();
      }, DELAY);
    });

    // Entrée = recherche immédiate (annule le délai en cours)
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearTimeout(timer);
      lastQuery = input.value.trim();
      run();
    });
  });
});
