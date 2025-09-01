// Selectors

//by-id
// document.getElementById("soma").innerText="show";
// document.getElementById("soma").innerHTML="<h1>show</h1>";


//by-class-name(returns  result in collections)
// const variable1=document.getElementsByClassName("class1")[0].innerHTML
// console.log(variable1)

// const variable2=document.getElementsByClassName("class1")[1].innerHTML
// console.log(variable2)


// --------------------------------------------------------------------------------------------------------


//by-queryselector (selects first id/class)
// const query=document.querySelector(".class1").innerHTML
// console.log(query)

//by-queryselectorall (selects all )
// const queryall=document.querySelectorAll(".class1").innerHTML
// console.log(queryall)


// --------------------------------------------------------------------------------------------------------


//datatypes
// x=2
// y=7
// console.log(x+y);

// var->function scope, can be redeclared re-assigned and hoisted(initilises with undefined)
// let->block scope, cannot be redeclared but can be re-assigned and hoisted(does'nt initilises so->reference errror)
// const->block scope, cannot be redeclared re-assigned but hoisted(does'nt initilises so->reference errror)

// var a=3;
// let b=5;
// const c=7;
// console.log(a,b,c);



// --------------------------------------------------------------------------------------------------------


// strings
// a="soma"
// b="shekar"
// console.log(a+b)

// console.log("6"+"7"); 
// console.log(4+4);
// console.log(4+"7");
// console.log("4"+9);
// console.log(4-"7");
// console.log("7"+"6");


// equal and strict equal
// a=2
// b="2"
// console.log(a==b)
// console.log(a===b)




//other datatypes
// let h=true;
// console.log(typeof(h))

// let j=null
// console.log(j);
// console.log(typeof(j))


// --------------------------------------------------------------------------------------------------------


//function->hoisted-own's this
// function greet(){
//     console.log("hiiiiiiii soma");
// }
// greet()

//arrow function->not hoisted -does'nt own this
// const greet=()=>{
//     console.log("looo soma")
// }
// greet()

//function expression ->not hoisted but own this
// const greet=function(){
//     console.log("looo soma")
// }
// greet()


//function with return
// function return_func(){
//     return "soma"
// }
// console.log(return_func())


//IIFE-Immediately Invoked Function Expression
// (function(){
//     console.log("immediate")
// }())


// --------------------------------------------------------------------------------------------------------



//timing-functions
// setTimeout(function(){
// console.log("hiii")
// },4000)


// setInterval(function(){
//     console.log("hloo")
// },2000)


// --------------------------------------------------------------------------------------------------------


//template literals
// a="soma";
// console.log("hi my name is " +a)
// console.log(`hi my name is ${a}`)


// --------------------------------------------------------------------------------------------------------


//rest operator
// function aki(a,b,...arg){
//     console.log(a,b,arg)
// }
// aki(3,4,5,6,7,8)

//spread operator
// const arr1=[1,3,4,5]
// const arr2=[...arr1]
// console.log(arr2)


// --------------------------------------------------------------------------------------------------------


//callback functions
// function one(){
//     console.log("one")
// }

// function two(name,gghuh){
//     gghuh()
// }

// two("soma",one)



// --------------------------------------------------------------------------------------------------------


//LOOPS

const a=[1,2,3,4,5]

//while
// let i=0
// while(i<a.length){
//     console.log(a[i])
//     i++
// }

// do-while 
// let i=0
// do{
//     console.log(a[i])
//     i++
// }while(i<a.length)


// for
// for(let k=0 ; k<a.length;k++){
//     console.log(a[k])
// }

// for-of
// for(let k of a){
//     console.log(k)
// }

// for-each
// a.forEach(element => {
//     console.log(element*element);
    
// });


// --------------------------------------------------------------------------------------------------------


// a=[1,2,3,4,5]

//map
// let squrd=a.map(function(e){
//     return e*e
// })
// console.log(squrd);

//filter
// let filtered=a.filter(e=> {return e>2})
// console.log(filtered);

//reduce
// let reduced=a.reduce((total,e)=>{ return total+e})
// console.log(reduced);



// INTERVIEW-TRICKY (var and let dilemma in loops)

// for (let i = 0; i < 3; i++) {
//     setTimeout(() => console.log(i), 1000);
//   }
  

// for (var i = 0; i < 3; i++) {
//     setTimeout(() => console.log(i), 1000);
//   }
  

// --------------------------------------------------------------------------------------------------------


// events
// const button=document.getElementById("button")
// button.addEventListener("click",()=>{
//     console.log("hii from mumbai")

// })


//query-foreach

//normal way for single element
// const box=document.getElementsByClassName("box")[0]
// box.addEventListener("click",()=>{
//     console.log(box.textContent);
    
// })

//for multiple
// const boxes=document.querySelectorAll(".box")
// boxes.forEach((box)=>{
//     box.addEventListener("click",(e)=>{
//         console.log(box.textContent);
        
//     })
// })

// const boxes=document.querySelectorAll(".box")
// boxes.forEach((box)=>{
// box.addEventListener("click",()=>{
//     console.log(box.textContent)
// })
// })


// --------------------------------------------------------------------------------------------------------


//objects
// const person = {
//     firstName: "John",
//     lastName: "Doe",
//     age: 50,
//     eyeColor: "blue",
//     fullName : function() {
//         return this.firstName + " " + this.lastName;
//       }
//   };

// console.log(person.firstName)
// console.log(person["firstName"])
// console.log(person.fullName())


// looping object
// for(let x in person){
//     console.log(person[x])
// }

// destructuring in object
// console.log(person.firstName ,person.lastName,person.age)
// //OR
// const {firstName,lastName,age}=person
// console.log(firstName,lastName,age)


// destructuring in array
// const array=[2,3,4,5]
// let [a,b,c,d]=array
// console.log(a,b,c,d)
// --------------------------------------------------------------------------------------------------------


//event propagation
//bubbling-phase-false---bottom->top
//Capturing-phase-true---top->bottom

// const grandfather=document.getElementsByClassName("grandfather")[0]
// const parent=document.getElementsByClassName("parent")[0]
// const child=document.getElementsByClassName("child")[0]

// grandfather.addEventListener("click",(e)=>{
//     console.log("grandfather-div is clicked")
// },true)


// parent.addEventListener("click",(e)=>{
//     console.log("Parent-div is clicked")
// },true)

// child.addEventListener("click",(e)=>{
//     console.log("Child-div is clicked")
//     e.stopPropagation()
//     // e.stopImmediatePropagation()
// },true)




// child.addEventListener("click",(e)=>{
//     console.log("this will not be executed")
    
// },true)


// --------------------------------------------------------------------------------------------------------


//preventdefault
// const form=document.getElementById("form");
// const nam=document.getElementById("name")
// form.addEventListener("submit",(e)=>{
//     // e.preventDefault()

//     if(nam.value=="soma"){
//         form.submit()
//     }
//     else{
//         alert("not soma")
//     }
// })


// --------------------------------------------------------------------------------------------------------


//synchronus and asynchronus with event loop and call stack concept

// call stack ---eventloop and callback queue

// console.log("first")

// function second(){
//     console.log("second")
// }
// second()

// setTimeout(()=>{console.log("third")},0)

// console.log("fourth")






// callback
// function orderFood(callback) {
//     console.log("Order placed...");
//     setTimeout(() => {
//       console.log("Food is ready!");
//       callback();
//     }, 2000);
//   }
  
//   function somefunction(){
//         console.log("Eating food")
      
//   }
//   orderFood(somefunction)  


//promise
// function orderFood() {
//     return new Promise((resolve, reject) => {
//       console.log("Order placed...");
//       setTimeout(() => {
//         resolve("Food is ready!");
//       }, 2000);
//     });
//   }
  
//   orderFood().then((message) => {
//     console.log(message);
//     console.log("Eating food ");
//   });


// async/await
// function orderFood() {
//     return new Promise((resolve) => {
//       console.log("Order placed...");
//       setTimeout(() => {
//         resolve("Food is ready!");
//       }, 2000);
//     });
//   }
  
//   async function eatFood() {
//     const message = await orderFood();
//     console.log(message);
//     console.log("Eating food ");
//   }
  

