const decbtn = document.getElementById("decrease");
const rstbtn = document.getElementById("reset");
const incbtn = document.getElementById("increase");
const cntlabel = document.getElementById("countlabel");
let count = 0;

incbtn.onclick = function() {
    count++;
    cntlabel.textContent = count;
}

decbtn.onclick = function() {
    count--;
    cntlabel.textContent = count;
}

rstbtn.onclick = function() {
    count = 0;
    cntlabel.textContent = count;
}