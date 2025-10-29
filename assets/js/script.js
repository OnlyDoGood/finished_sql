document.addEventListener("DOMContentLoaded", function() {
    const descriptionShow = document.querySelectorAll('.classes-description');
    descriptionShow.forEach(function(faq) {
        faq.addEventListener('click', function() {
            const targetid = faq.getAttribute('data-target');
            const targetFaq = document.getElementById(targetid);
            targetFaq.style.display = targetFaq.style.display === 'block' ? 'none' : 'block';
        }); // This parenthesis was missing
    });
});
   //for hambugger 
function showSidebar() {
    const sideBar = document.querySelector('.side-bar');
    sideBar.style.display = sideBar.style.display === 'flex' ? 'none' : 'flex';
    sideBar.style.transition = sideBar.style.transition === '.3s ease-in-out' ;
    
}
//for pop-up image

document.querySelectorAll('.img-box img').forEach(image => {
  image.onclick = () => {
    document.querySelector('.popup-img').style.display = 'flex';
    document.querySelector('.popup-img img').src = image.getAttribute('src');
  };
});

document.querySelector('.popup-img span').onclick = () => {
  document.querySelector('.popup-img').style.display = 'none';
};
document.getElementById('closeup').onclick = () => {
  document.querySelector('.popup-img').style.display = 'none';
};

// for login & Registration
function showForm(formid){
  document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
  document.getElementById(formid).classList.add("active");
}

