/* Open when someone clicks on the span element */
function openNav() {
  document.getElementById("mobile-nav").style.width = "100%";
}

/* Close when someone clicks on the "x" symbol inside the overlay */
function closeNav() {
  document.getElementById("mobile-nav").style.width = "0%";
}

var imageArray=["../assets/img/homepageimage1.jpg","../assets/img/homepageimage2.jpg"];
var arraySize=imageArray.length;setInterval(slideshow,2000);
var x=1;

function slideshow(){
  document.getElementById('slideshow1').src=imageArray[x];
  x++;

  if (x===arraySize) {
    x=0;
  }
}   

var imageArraysecond=["../assets/img/DennisRitchie.jpg","../assets/img/KenThompson.png"];
var arraySizesecond=imageArray.length;setInterval(slideshow2,2000);
var y=1;

function slideshow2(){
  document.getElementById('slideshow2').src=imageArraysecond[y];
  y++;

  if (y===arraySize) {
    y=0;
  }
}