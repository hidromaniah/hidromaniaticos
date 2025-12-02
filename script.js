console.log("Animaciones activadas");

// ScrollReveal
ScrollReveal().reveal('.sr-anim', {
    duration: 1200,
    distance: '40px',
    origin: 'bottom',
    easing: 'ease-out',
    interval: 150
});

// Menú hamburguesa
function toggleMenu() {
    document.querySelector(".menu").classList.toggle("active");
}

// Modo Oscuro
let oscuro = false;
function modoOscuro() {
    oscuro = !oscuro;
    document.body.style.filter = oscuro ? "brightness(65%)" : "brightness(100%)";
}

// Partículas animadas en el fondo
const canvas = document.getElementById("particles");
const ctx = canvas.getContext("2d");

canvas.width = innerWidth;
canvas.height = innerHeight;

let particles = [];

for (let i = 0; i < 80; i++) {
    particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 3 + 1,
        dx: (Math.random() - 0.5) * 1,
        dy: (Math.random() - 0.5) * 1
    });
}

function animate() {
    ctx.clearRect(0,0,canvas.width,canvas.height);
    particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
        ctx.fillStyle = "rgba(0,255,255,0.7)";
        ctx.fill();

        p.x += p.dx;
        p.y += p.dy;

        if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
        if (p.y < 0 || p.y > canvas.height) p.dy *= -1;
    });

    requestAnimationFrame(animate);
}

animate();
