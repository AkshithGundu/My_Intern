//Hoisting phases - creation and execution phases
var a = 50;
console.log(a);

//Variable declaration - let,var and const

//primitive data type - string,number,boolean and Symbol
//NON Primitive data type - Array, Object and Function
let x=10;
console.log(x);

//Scope of a variable
        //Var - Global Scope
        //let,const - Local Scope
var i;
for(i=0;i<10;i++) {
    console.log(i);
}
console.log("   ")
console.log(i);

//Callback function
function hello(name,Callback) {
    console.log("Hello"+name);
    Callback();
}
function callme() {
    console.log("I am a Callback function");
}

hello("Akshth",callme);

//function call,apply and BIND

//Shallow Copy and Deep Copy

//Undefined, NULL and NAN , ==, ===,typeof()

//Why JS is Single Threaad langugae that can be non-blocking

//JS Prototype Vs Class,constructor

//JS "Use Strict"

//Array in JS
var fruits = ["Apple","Banana","Mango","Dragon"];
//Array Slice,Splice,indexing
//Array map function,reduce function,Arrow Function
//Array filter method,every method,some method,includes method
//Sort array by field,Array merging
//Array Copywithin
//Event Bubbling and capturing
//Cookile Vs Local Storage Vs Session Storage
//Fetch API Vs XML Http Request
fetch("data.json").then(i>=i.json()).then(i=>{
    i.forEach(j=>{
        console.log(j);
    })
})

//fetch headers autorization
const token = localStorage.getItem('token');

const response = await fetch(apiURL);


//Spread Operator,Rest Operator,Destructing
//Promise(chaining,catch,catch finally)
        //promise object can be : Pending,Fulfilled,Rejected

//Sync Vs Async,await

//04-08-2025
//Hooks,state,reducer,Useref,Todo list with react
//Payload
//mount,update,unmount - 3 phases handled by UseEffect
//Life cycles in functional base components

// 05-08-2025
//Destructiing,Todo list,
//performance related tools - callback

//router-tend to create SPA,XML- Ecommerce site

