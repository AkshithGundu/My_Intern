const mycheckbox = document.getElementById("mycheckbox")

const visabtn = document.getElementById("visabtn");
const masterbtn = document.getElementById("masterbtn");
const rupaybtn = document.getElementById("rupaybtn");

const mysubmit = document.getElementById("mysubmit");

const subresult = document.getElementById("subresult");
const paymentresult = document.getElementById("paymentresult");

mysubmit.onclick = function() {
    if(mycheckbox.checked) {
        subresult.textContent = 'your are subscribed';
    }
    else {
        subresult.textContent = 'your are not subscribed';
    }

    if(visabtn.checked) {
        paymentresult.textContent = "You are paying through Visa";
    }
    else if(masterbtn.checked) {
        paymentresult.textContent = "You are paying through master";
    }
    else if(rupaybtn.checked) {
        paymentresult.textContent = "you are paying through Rupay";
    }
    else {
        paymentresult.textContent = "Please select the payment methods";
    }
}