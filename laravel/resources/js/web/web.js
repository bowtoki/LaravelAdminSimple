AOS.init({ duration: 800, easing:'ease-in-out', once:true });
document.querySelectorAll('.stat-number').forEach(counter => {
    let target = parseInt(counter.textContent.replace(/\D/g,'')), current = 0;
    let timer = setInterval(() => {
        current += target/100;
        if(current >= target){
            counter.textContent = counter.textContent.replace(/\d+/, target);
            clearInterval(timer);
        } else counter.textContent = counter.textContent.replace(/\d+/, Math.ceil(current));
    }, 30);
});
