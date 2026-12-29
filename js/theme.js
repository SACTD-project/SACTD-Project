/* SACTD public site theme helper (kept for backward compatibility).
   Uses the same storage key (sactd-theme) as header.php and assets/js/main.js. */
(() => {
 const root = document.documentElement;
 const button = document.getElementById("themeToggle");
 if (!button) return;
 const apply = theme => {
   root.dataset.theme = theme;
   button.setAttribute("aria-label", theme === "dark" ? "Switch to light theme" : "Switch to dark theme");
   button.setAttribute("aria-checked", String(theme === "dark"));
 };
 let current = "light";
 try { current = localStorage.getItem("sactd-theme") === "dark" ? "dark" : "light"; } catch (_) {}
 apply(current);
 button.addEventListener("click", () => {
   current = root.dataset.theme === "dark" ? "light" : "dark";
   try { localStorage.setItem("sactd-theme", current); } catch (_) {}
   const changeTheme = () => apply(current);
   if (typeof document.startViewTransition === "function" && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
     const bounds = button.getBoundingClientRect(), x = bounds.left + bounds.width / 2, y = bounds.top + bounds.height / 2;
     root.style.setProperty("--theme-origin-x", `${x}px`);
     root.style.setProperty("--theme-origin-y", `${y}px`);
     const transition = document.startViewTransition(changeTheme);
     const clearOrigin = () => { root.style.removeProperty("--theme-origin-x"); root.style.removeProperty("--theme-origin-y"); };
     transition.finished.then(clearOrigin, clearOrigin);
   } else { changeTheme(); }
 });
})();
