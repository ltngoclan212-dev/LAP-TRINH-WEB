// Draft only; TV1 copies to public/sw.js after reviewing cache rules.
const CACHE = 'timoroute-public-v1';
const ASSETS = ['./assets/logo.svg','./assets/hero.svg','./assets/style.css'];
self.addEventListener('install', event => {
    // TODO: pre-cache only the approved public static assets; handle install failure.
});
self.addEventListener('activate', event => {
    // TODO: delete old TimoRoute cache versions only.
});
self.addEventListener('fetch', event => {
    // TODO: for GET + same origin + exact approved static path, use cache strategy.
    // Never intercept/copy authenticated HTML, APIs, photos or POST requests.
});
