document.addEventListener("DOMContentLoaded", function() {
    const img = document.createElement('img');
    img.src ='/images/cookies.svg';
    img.id = "cookies-reset";
    img.style.display="block";
    img.onclick = function (){
        LaravelCookieConsent.reset();
        img.style.display = "none";
    };
    document.body.appendChild(img);
})