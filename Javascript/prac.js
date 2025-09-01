console.log("Hii");

// let call=()=> {
//     const ac = document.getElementById("demo").innerHTML="This is Akshth";
//     return ac;
// }


// function myDisplay(some) {
//     document.getElementById("demo").innerHTML=some;
// }

// function myCalc(num1,num2) {
//     let sum = num1*num2+num2-num1/num1*num2;
//     console.log(sum);
// }

// myCalc(5,10,myDisplay);


//------------------------------------

// console.log("Akshh");
// console.log("Vinay");
// setTimeout(()=>{
//     myCalc(5,10)
// },1000);
// console.log("Shashank");
// console.log("Vignesh");

let myProm = new Promise(function(resolve,reject){
    let success = true;

    if(success) {
        resolve("Okkkk");
    }
    else {
        reject("Error");
    }
});

myProm.then(
    function(value){console.log("Result")
        
    },
    function(error){console.log("Error")},
);
