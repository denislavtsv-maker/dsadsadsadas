/* AUREON site artwork bridge. Applies admin-managed visuals to the currently deployed cPanel build. */
(() => {
  'use strict';

  const API = '/api/v1';
  const STYLE_ID = 'aureon-site-assets-style';
  let assets = {};
  let adminCheckPending = false;
  let adminAuthorized = false;
  let adminDenied = false;
  let adminLinkAdded = false;
  let applying = false;

  const get = (key) => assets && assets[key] && typeof assets[key].url === 'string' ? assets[key].url : '';
  const path = () => window.location.pathname.replace(/\/+$/, '') || '/';
  const abs = (url) => { try { return new URL(url, location.origin).href; } catch { return ''; } };

  function setBg(node, url, overlay) {
    if (!node) return;
    if (!Object.prototype.hasOwnProperty.call(node.dataset, 'aureonOriginalBg')) {
      node.dataset.aureonOriginalBg = node.style.backgroundImage || '';
    }
    if (!url) {
      if (Object.prototype.hasOwnProperty.call(node.dataset, 'aureonAssetBackground')) {
        node.style.backgroundImage = node.dataset.aureonOriginalBg || '';
        delete node.dataset.aureonAssetBackground;
        node.classList.remove('aureon-card-art', 'aureon-site-banner');
      }
      delete node.dataset.aureonOriginalBg;
      return;
    }
    const safeUrl = abs(url);
    if (!safeUrl) return;
    const value = `${overlay || 'linear-gradient(90deg, rgba(10,14,24,.82), rgba(10,14,24,.28))'}, url("${safeUrl.replace(/["\\]/g, '')}")`;
    if (node.dataset.aureonAssetBackground !== value) {
      node.style.backgroundImage = value;
      node.style.backgroundSize = 'cover';
      node.style.backgroundPosition = 'center';
      node.dataset.aureonAssetBackground = value;
    }
  }

  function setImage(node, url, alt = '') {
    if (!node) return;
    if (!Object.prototype.hasOwnProperty.call(node.dataset, 'aureonOriginalSrc')) node.dataset.aureonOriginalSrc = node.getAttribute('src') || '';
    if (url) {
      const safeUrl = abs(url);
      if (safeUrl && node.src !== safeUrl) node.src = safeUrl;
      if (alt) node.alt = alt;
    } else if (Object.prototype.hasOwnProperty.call(node.dataset, 'aureonOriginalSrc')) {
      node.src = node.dataset.aureonOriginalSrc;
      delete node.dataset.aureonOriginalSrc;
    }
  }

  function ensureStyles() {
    if (document.getElementById(STYLE_ID)) return;
    const style = document.createElement('style');
    style.id = STYLE_ID;
    style.textContent = `
      body.aureon-has-app-background{isolation:isolate;background:var(--bg,#0b0e12)}
      body.aureon-has-app-background::before{content:"";position:fixed;inset:0;z-index:-1;pointer-events:none;background-image:linear-gradient(180deg,rgba(9,12,20,.84),rgba(9,12,20,.93)),var(--aureon-active-background);background-size:cover;background-position:center;background-attachment:fixed}
      .brand .aureon-custom-logo{display:block;width:auto;max-width:128px;max-height:34px;object-fit:contain}
      .page-heading.aureon-site-banner{padding:24px;border:1px solid var(--line,#293447);border-radius:14px;background-size:cover;background-position:center;min-height:110px}
      .workspace-shortcuts>a.aureon-card-art{background-size:cover;background-position:center;border:1px solid rgba(160,190,230,.16)}
      .site-assets-admin-link{display:inline-flex!important;align-items:center;min-height:36px;padding:7px 11px;border:1px solid var(--line,#2a384d)!important;border-radius:8px;color:var(--accent,#70d7f0)!important;background:var(--raised,#1e2431)!important;font-size:12px;font-weight:700;white-space:nowrap;cursor:pointer;text-decoration:none}
      .site-assets-admin-link:hover{filter:brightness(1.15)}
    `;
    document.head.appendChild(style);
  }

  function applyBrand() {
    const logo = get('brand.logo');
    document.querySelectorAll('.brand').forEach((brand) => {
      // The current React Brand component already renders/updates this image via context.
      // Never inject a second logo over it; retain the bridge only for legacy brand markup.
      const reactManaged = brand.querySelector('img.brand-custom-logo');
      if (reactManaged) {
        if (logo) setImage(reactManaged, logo, assets['brand.logo']?.alt || 'AUREON');
        return;
      }
      let image = brand.querySelector('.aureon-custom-logo');
      const svg = brand.querySelector('svg');
      const wordmark = brand.querySelector('b');
      if (logo) {
        if (!image) {
          image = document.createElement('img');
          image.className = 'aureon-custom-logo';
          image.loading = 'eager';
          brand.insertBefore(image, brand.querySelector('b') || null);
        }
        setImage(image, logo, assets['brand.logo']?.alt || 'AUREON');
        if (svg) svg.hidden = true;
        if (wordmark) wordmark.hidden = true;
      } else if (image) {
        image.remove();
        if (svg) svg.hidden = false;
        if (wordmark) wordmark.hidden = false;
      } else {
        if (svg) svg.hidden = false;
        if (wordmark) wordmark.hidden = false;
      }
    });

    const favicon = get('brand.favicon');
    let faviconLink = document.querySelector('link[data-aureon-custom-favicon="true"]');
    if (favicon) {
      if (!faviconLink) {
        faviconLink = document.createElement('link');
        faviconLink.rel = 'icon';
        faviconLink.dataset.aureonCustomFavicon = 'true';
        document.head.appendChild(faviconLink);
      }
      faviconLink.type = assets['brand.favicon']?.type || 'image/png';
      faviconLink.href = abs(favicon);
    } else if (faviconLink) {
      faviconLink.remove();
    }
  }

  function applyHome() {
    const hero = get('banner.home');
    document.querySelectorAll('.orbit-art').forEach((image) => setImage(image, hero));
    document.querySelectorAll('.kai-hero').forEach((node) => setBg(node, hero, 'linear-gradient(90deg, rgba(10,14,24,.94) 0%, rgba(10,14,24,.74) 45%, rgba(10,14,24,.18) 100%)'));
    const shortcutKeys = { '/pulse': 'card.home.pulse', '/circles': 'card.home.circles', '/arcade': 'card.home.arcade', '/intelligence': 'card.home.intelligence' };
    document.querySelectorAll('.workspace-shortcuts > a').forEach((card) => {
      let target = '';
      try { target = new URL(card.href, location.origin).pathname; } catch {}
      const image = get(shortcutKeys[target] || '');
      setBg(card, image, 'linear-gradient(100deg, rgba(15,20,32,.96), rgba(15,20,32,.58))');
      card.classList.toggle('aureon-card-art', !!image);
    });
  }

  function applyPageBanner() {
    const p = path();
    let key = '';
    if (p === '/pulse') key = 'banner.pulse';
    else if (p === '/discover') key = 'banner.discover';
    else if (p === '/circles') key = 'banner.circles';
    else if (/^\/circles\/[^/]+$/.test(p)) key = 'community.default_banner';
    else if (p === '/messages' || p.startsWith('/messages/')) key = 'banner.messages';
    else if (p === '/live' || p.startsWith('/live/')) key = 'banner.live';
    else if (p === '/arcade' || p.startsWith('/arcade/')) key = 'banner.arcade';
    else if (p === '/vault') key = 'banner.vault';
    else if (p === '/intelligence' || p.startsWith('/intelligence/')) key = 'banner.intelligence';
    else if (p === '/store') key = 'banner.store';
    else if (p === '/profile' || p.startsWith('/profile/')) key = 'banner.profile';
    const image = get(key);
    document.querySelectorAll('.page-heading').forEach((heading) => {
      setBg(heading, image, 'linear-gradient(90deg, rgba(10,14,24,.96) 0%, rgba(10,14,24,.72) 58%, rgba(10,14,24,.25) 100%)');
      heading.classList.toggle('aureon-site-banner', !!image);
    });
  }

  function applyCardsAndBackgrounds() {
    const p = path();
    const auth = get('background.auth');
    document.querySelectorAll('.auth-art').forEach((node) => setBg(node, auth, 'linear-gradient(135deg, rgba(8,12,22,.25), rgba(8,12,22,.5))'));

    const discoverMap = { '/pulse': 'card.discover.pulse', '/circles': 'card.discover.circles', '/arcade': 'card.discover.arcade' };
    const homeMap = { '/pulse': 'card.home.pulse', '/circles': 'card.home.circles', '/arcade': 'card.home.arcade', '/intelligence': 'card.home.intelligence' };
    document.querySelectorAll('.module-card').forEach((card) => {
      let target = '';
      try { target = new URL(card.href, location.origin).pathname; } catch {}
      const key = p === '/' ? homeMap[target] : discoverMap[target];
      setBg(card, get(key || ''), 'linear-gradient(95deg, rgba(11,16,32,.96) 4%, rgba(11,16,32,.46) 72%)');
    });

    document.querySelectorAll('.store-hero').forEach((node) => setBg(node, get('card.store.hero'), 'linear-gradient(100deg, rgba(17,26,27,.95), rgba(17,26,27,.5))'));
    const messages = get('background.messages') || get('chat.background');
    document.querySelectorAll('.messenger').forEach((node) => setBg(node, messages, 'linear-gradient(180deg, rgba(12,17,28,.92), rgba(12,17,28,.88))'));

    const defaultBanner = get('profile.default_banner');
    document.querySelectorAll('.profile-banner,.profile-cover').forEach((node) => {
      // Support both legacy and current profile markup. Never replace a member's own upload.
      const wasBridge = Object.prototype.hasOwnProperty.call(node.dataset, 'aureonAssetBackground');
      const hasInlineCustom = !!node.style.backgroundImage && !wasBridge;
      if (!hasInlineCustom) setBg(node, defaultBanner, 'linear-gradient(90deg, rgba(12,18,28,.20), rgba(12,18,28,.12))');
    });

    const defaultCommunityBanner = get('community.default_banner');
    document.querySelectorAll('.circle-profile-cover,.circle-card-cover').forEach((node) => {
      // Use the administrator's community artwork only when the community has no custom cover.
      const wasBridge = Object.prototype.hasOwnProperty.call(node.dataset, 'aureonAssetBackground');
      const hasInlineCustom = !!node.style.backgroundImage && !wasBridge;
      if (!hasInlineCustom) setBg(node, defaultCommunityBanner, 'linear-gradient(90deg, rgba(12,18,28,.22), rgba(12,18,28,.34))');
    });

    const defaultAvatar = get('profile.default_avatar');
    document.querySelectorAll('.avatar').forEach((node) => {
      const custom = node.querySelector('img.aureon-default-avatar');
      if (!defaultAvatar) { if (custom) custom.remove(); return; }
      if (node.querySelector('img:not(.aureon-default-avatar)')) { if (custom) custom.remove(); return; }
      const image = custom || document.createElement('img');
      image.className = 'aureon-default-avatar';
      image.src = abs(defaultAvatar);
      image.alt = '';
      image.loading = 'lazy';
      if (!custom) node.appendChild(image);
    });

    const activeBg = (p === '/vault' && get('background.vault')) || get('background.app');
    document.documentElement.style.setProperty('--aureon-active-background', activeBg ? `url("${abs(activeBg).replace(/["\\]/g, '')}")` : 'none');
    document.body.classList.toggle('aureon-has-app-background', !!activeBg);
  }

  function insertAdminMediaShortcut() {
    if (path() !== '/admin') return false;
    if (document.querySelector('.site-assets-admin-link')) { adminLinkAdded = true; return true; }
    const bars = [...document.querySelectorAll('.tabs')];
    const tabBar = bars.find((bar) => /Overview|Преглед/.test(bar.textContent || '') && /Users|Потребители/.test(bar.textContent || ''));
    if (!tabBar) return false;
    const link = document.createElement('a');
    link.href = '/admin-media.php';
    link.className = 'site-assets-admin-link';
    link.textContent = 'Visual assets / Визуални ресурси';
    tabBar.appendChild(link);
    adminLinkAdded = true;
    return true;
  }

  function addAdminMediaShortcut() {
    if (path() !== '/admin' || adminDenied) return;
    if (document.querySelector('.site-assets-admin-link')) { adminLinkAdded = true; return; }
    adminLinkAdded = false;
    if (adminAuthorized) { insertAdminMediaShortcut(); return; }
    if (adminCheckPending) return;
    adminCheckPending = true;
    fetch(`${API}/admin/assets`, { credentials: 'same-origin', headers: { Accept: 'application/json' }, cache: 'no-store' })
      .then(async (response) => {
        let payload = null;
        try { payload = await response.json(); } catch {}
        const allowed = response.ok || (response.status === 503 && payload?.error?.code === 'site_assets_migration_required');
        adminAuthorized = allowed;
        adminDenied = !allowed;
        if (allowed) insertAdminMediaShortcut();
      })
      .catch(() => { adminDenied = true; /* Keep the shortcut hidden when not authenticated. */ })
      .finally(() => { adminCheckPending = false; });
  }

  function apply() {
    if (applying || !document.body) return;
    applying = true;
    try {
      ensureStyles();
      applyBrand();
      applyHome();
      applyPageBanner();
      applyCardsAndBackgrounds();
      addAdminMediaShortcut();
    } finally { applying = false; }
  }

  async function load() {
    try {
      const response = await fetch(`${API}/site-assets`, { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } });
      if (!response.ok) return;
      const payload = await response.json();
      assets = payload && payload.assets && typeof payload.assets === 'object' ? payload.assets : {};
      apply();
    } catch { /* Keep bundled AUREON artwork. */ }
  }

  const start = () => {
    void load();
    // Refresh metadata periodically so changes made in another admin tab appear without clearing browser cache.
    window.setInterval(() => { void load(); }, 12000);
    const observer = new MutationObserver(() => apply());
    if (document.body) observer.observe(document.body, { childList: true, subtree: true });
    window.addEventListener('popstate', () => { adminLinkAdded = false; adminDenied = false; apply(); });
    window.addEventListener('aureon:site-assets-updated', () => { void load(); });
    let lastPath = path();
    window.setInterval(() => {
      const currentPath = path();
      if (currentPath !== lastPath) {
        lastPath = currentPath;
        adminLinkAdded = false;
        adminDenied = false;
        apply();
      }
    }, 500);
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();
