'use strict';
// Vĩnh Chi: reusable animation helper; not initialized automatically.
export function routePoint(path, vehicle, percent) {
    const p = Math.max(0, Math.min(100, Number(percent) || 0));
    const point = path.getPointAtLength(path.getTotalLength() * p / 100);
    vehicle.setAttribute('transform', `translate(${point.x},${point.y})`);
    return p;
}
// TODO: run/pause/reset with requestAnimationFrame, preview images and authorized polling.
// Extract corresponding existing code from assets/app.js; never initialize two competing listeners.

export function createRoutePlayer(path, vehicle, onProgress) {
    let progress = 0, frame = null;
    function start() { /* TODO: requestAnimationFrame, elapsed time, use routePoint and stop at 100%. */ }
    function pause() { /* TODO: cancelAnimationFrame(frame), retain progress. */ }
    function reset() { /* TODO: pause, progress=0, routePoint, update UI. */ }
    return {start, pause, reset};
}
export async function fetchTracking(url) {
    // TODO: same-origin authorized request; handle 401/403/error; no cache; stop polling on logout.
    throw new Error('TODO: fetch tracking');
}
export function previewPhotos(input, container) {
    // TODO: validate count/type/size for UI, preview via object URL, revoke URLs on cleanup.
}
