let searchForm = document.querySelector(".search-form");

document.querySelector("#search-btn").onclick = () =>{
    searchForm.classList.toggle("active");
    shoppingCart.classList.remove("active");
    barradenavegacion.classList.remove("active");
}

let shoppingCart = document.querySelector(".shopping-cart");

document.querySelector("#cart-btn").onclick = () =>{
    shoppingCart.classList.toggle("active");
    searchForm.classList.remove("active");
    barradenavegacion.classList.remove("active");
}

let barradenavegacion = document.querySelector(".barradenavegacion");

document.querySelector("#menu-btn").onclick = () =>{
    barradenavegacion.classList.toggle("active");
    searchForm.classList.remove("active");
    shoppingCart.classList.remove("active");
}

window.onscroll = ()  =>{
    searchForm.classList.remove("active");
    shoppingCart.classList.remove("active");
    barradenavegacion.classList.remove("active");
}

var swiper = new Swiper(".comidasslider", {
    loop:true,
    spaceBetween: 20,
    autoplay:{
        delay:7500,
        disableOnInteraction: false,
    },
    centeredSlides: true, 
    breakpoints: {
        0: {
            slidesPerview: 1,
        },
        768:{
            slidesPerview: 2,
        },
        1020: {
            slidesPerview: 3,
        },
    },
});

var swiper = new Swiper(".bebidasslider", {
    loop:true,
    spaceBetween: 20,
    autoplay:{
        delay:7500,
        disableOnInteraction: false,
    },
    centeredSlides: true, 
    breakpoints: {
        0: {
            slidesPerview: 1,
        },
        768:{
            slidesPerview: 2,
        },
        1020: {
            slidesPerview: 3,
        },
    },
});



