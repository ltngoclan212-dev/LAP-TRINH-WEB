let promptEvent;
const modal=document.getElementById('instructions');
const installed=()=>matchMedia('(display-mode: standalone)').matches || navigator.standalone===true;
const status=document.getElementById('install-status');
window.addEventListener('beforeinstallprompt',e=>{e.preventDefault();promptEvent=e;status.textContent='Ứng dụng sẵn sàng cài trên thiết bị này.';});
window.addEventListener('appinstalled',()=>{promptEvent=null;status.textContent='TimoRoute đã được cài đặt.';});
if(installed())document.querySelectorAll('[data-install]').forEach(el=>el.hidden=true);
if('serviceWorker' in navigator && window.isSecureContext && location.protocol!=='file:')navigator.serviceWorker.register('./sw.js').catch(e=>console.warn('Service worker:',e));
for(const button of document.querySelectorAll('[data-install]'))button.addEventListener('click',async()=>{if(promptEvent){const event=promptEvent;promptEvent=null;await event.prompt();const result=await event.userChoice;if(result.outcome==='accepted')status.textContent='Đã chấp nhận yêu cầu cài đặt.';return;}document.getElementById('instructions-status').textContent=location.protocol==='file:'||!window.isSecureContext?'Bạn đang mở bản xem trước. Muốn cài PWA, hãy chạy bằng localhost hoặc mở link HTTPS đã deploy.': 'Nếu trình duyệt không hiện nút cài tự động, hãy sử dụng menu trình duyệt theo hướng dẫn dưới đây.';modal.showModal();});
