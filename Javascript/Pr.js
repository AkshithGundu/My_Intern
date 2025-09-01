console.log("Hello");

// document.getElementById("aksh").innerHTML="Hii Akshith"
// document.getElementById("aksh").innerHTML="show"

// const vs = document.getElementsByClassName("cls1")[0].innerHTML
// console.log(vs)

// console.log("Hioshs")

// const vsf = document.getElementsByClassName("cls1")[1].innerHTML
// console.log(vsf)

// const clg = {
//     name:"Akshth",
//     id:6626,
//     branch:"AIML"
// }

// const clc = document.getElementById("click")

// clc.onclick=function(){
//    alert="This is Button";
// }
// let text="";
// for (let x in clg) {
//     text+=clg[x]+" ";
// }
// document.getElementById("aksh").innerHTML = text;

// document.getElementById("aksh").innerHTML = "This is"+clg.name;
// let x=10,y=20;
// console.log(x+y);
/*window.alert(5+10);*/

/*---------------------------Function---------------*/
// function add(a,b) {
//     return a+b;
// }
/*let value = add(10,5);*/
// document.getElementById("aksh").innerHTML= add(10,5);

// template literals
// let x = "Arjun"
// let y = "Karthik"

// total = `This is ${x} + ${y}`

// document.getElementById("demo").innerHTML=total


// const a = 5;
// const b = "hi";
// const c = 3+b;
// console.log(c);
// console.log(typeof(c));


$(document).ready(function(){
    $("p").mouseenter(function(){
     $(this).hide();
    });
});

$(document).ready(function(){
    $("#aksh").hover(function(){
    alert("You need to leave now");
    });
});