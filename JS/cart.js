// Change main image on thumbnail click
let featuredImg = document.getElementById("featured-image");
let smallImgs = document.getElementsByClassName("small-Img");

for (let i = 0; i < smallImgs.length; i++) {
  smallImgs[i].addEventListener("click", function () {
    featuredImg.src = this.src;

    for (let j = 0; j < smallImgs.length; j++) {
      smallImgs[j].classList.remove("sm-card");
    }

    this.classList.add("sm-card");
  });
}

// Add to cart
function addToCart() {
  let qty = document.getElementById("qty").value;
  alert(qty + " item(s) added to cart ✅");
}

// Buy now
function buyNow() {
  let qty = document.getElementById("qty").value;
  window.location.href = "checkout.html";
}
