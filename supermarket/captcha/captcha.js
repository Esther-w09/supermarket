let currentCaptcha = '';

const captchaChars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

function generateCaptchaCode(length = 4) {
    let code = '';
    for (let i = 0; i < length; i++) {
        code += captchaChars.charAt(Math.floor(Math.random() * captchaChars.length));
    }
    return code;
}

function drawCaptcha(canvas, code) {
    const ctx = canvas.getContext('2d');
    const width = canvas.width;
    const height = canvas.height;

    ctx.fillStyle = '#f0f0f0';
    ctx.fillRect(0, 0, width, height);

    ctx.setLineDash([5, 3]);
    ctx.strokeStyle = '#ccc';
    ctx.lineWidth = 1;
    for (let i = 0; i < 6; i++) {
        ctx.beginPath();
        ctx.moveTo(Math.random() * width, Math.random() * height);
        ctx.lineTo(Math.random() * width, Math.random() * height);
        ctx.stroke();
    }

    ctx.setLineDash([]);
    for (let i = 0; i < 30; i++) {
        ctx.fillStyle = `rgba(${Math.random() * 255}, ${Math.random() * 255}, ${Math.random() * 255}, 0.3)`;
        ctx.fillRect(Math.random() * width, Math.random() * height, 2, 2);
    }

    ctx.font = 'bold 24px Arial';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    const charWidth = width / (code.length + 1);
    for (let i = 0; i < code.length; i++) {
        const x = charWidth * (i + 1);
        const y = height / 2 + (Math.random() - 0.5) * 10;
        const rotation = (Math.random() - 0.5) * 0.4;

        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(rotation);

        const hue = Math.random() * 60 + 200;
        ctx.fillStyle = `hsl(${hue}, 70%, 40%)`;
        ctx.fillText(code[i], 0, 0);
        ctx.restore();
    }

    ctx.strokeStyle = '#999';
    ctx.lineWidth = 2;
    ctx.beginPath();
    for (let i = 0; i < 3; i++) {
        ctx.moveTo(0, height * (i + 1) / 4);
        ctx.lineTo(width, height * (i + 1) / 4);
    }
    ctx.stroke();
}

function initCaptcha() {
    const canvas = document.getElementById('captchaCanvas');
    if (!canvas) return;

    currentCaptcha = generateCaptchaCode();
    drawCaptcha(canvas, currentCaptcha);
}

function refreshCaptcha() {
    const canvas = document.getElementById('captchaCanvas');
    if (!canvas) return;

    currentCaptcha = generateCaptchaCode();
    drawCaptcha(canvas, currentCaptcha);
}

function validateCaptcha(input) {
    return input.toLowerCase() === currentCaptcha.toLowerCase();
}