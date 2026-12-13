/* Nagłówek serwisu: menu mobilne, cień po przewinięciu i licznik obserwowanych (certicars_favs). */
var _menuScrollY = 0;
function cmToggle(btn) {
    const n = document.getElementById('navMobile');
    const o = n.classList.toggle('open');
    btn.setAttribute('aria-expanded', o);
    const st = document.body.style;
    if (o) {
        _menuScrollY = window.scrollY;
        Object.assign(st, {overflow: 'hidden', position: 'fixed', top: '-' + _menuScrollY + 'px', left: '0', right: '0', width: '100%'});
    } else {
        Object.assign(st, {overflow: '', position: '', top: '', left: '', right: '', width: ''});
        window.scrollTo(0, _menuScrollY);
    }
}
window.ccNavFavs = function () {
    let n = 0;
    try { n = JSON.parse(localStorage.getItem('certicars_favs') || '[]').length; } catch (_) {}
    ['navFavBadge', 'navMobFavCount'].forEach(id => {
        const el = document.getElementById(id);
        if (el) { el.textContent = n; el.style.display = n ? 'flex' : 'none'; }
    });
};
(function () {
    const h = document.getElementById('siteHeader');
    const onScroll = () => h.classList.toggle('scrolled', window.scrollY > 4);
    window.addEventListener('scroll', onScroll, {passive: true}); onScroll();
    window.ccNavFavs();
})();
