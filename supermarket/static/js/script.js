function togglePassword(fieldId = 'password') {
    const passwordField = document.getElementById(fieldId);
    const type = passwordField.type === 'password' ? 'text' : 'password';
    passwordField.type = type;
}

function refreshCaptcha() {
    const captchaImg = document.getElementById('captchaimg');
    captchaImg.src = '/api/get_captcha?' + Date.now();
}

function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const strengthFill = document.getElementById('strengthfill');
    const strengthText = document.getElementById('strengthtext');
    
    let score = 0;
    
    if (password.length >= 8) score++;
    if (/[a-z]/.test(password)) score++;
    if (/[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[!@#$%^&*()_+\-=\[\]{}|;:,.<>?]/.test(password)) score++;
    
    let strength, color, width;
    
    switch (score) {
        case 0:
        case 1:
            strength = '弱';
            color = '#dc3545';
            width = '20%';
            break;
        case 2:
            strength = '弱';
            color = '#dc3545';
            width = '40%';
            break;
        case 3:
            strength = '中';
            color = '#ffc107';
            width = '60%';
            break;
        case 4:
            strength = '强';
            color = '#28a745';
            width = '80%';
            break;
        case 5:
            strength = '强';
            color = '#28a745';
            width = '100%';
            break;
    }
    
    strengthFill.style.width = width;
    strengthFill.style.background = color;
    strengthText.textContent = `密码强度：${strength}`;
    strengthText.style.color = color;
}