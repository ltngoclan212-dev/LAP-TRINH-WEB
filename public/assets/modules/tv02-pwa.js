// TV2: integration draft; TV1 approves public root manifest/sw before enabling.
let installEvent = null;
export function bindInstall(button) {
    // TODO: register beforeinstallprompt, prevent default, save event and show button.
    // TODO: on click, prompt only when an event exists; otherwise show browser-specific instructions.
    // TODO: clear event after userChoice/appinstalled.
}
export async function registerWorker(workerUrl) {
    // TODO: check secure context + serviceWorker support, approved same-origin URL and scope.
    // Worker must be placed at public root by TV1; never cache authenticated PHP/API/photo responses.
    throw new Error('TODO: service worker registration');
}
