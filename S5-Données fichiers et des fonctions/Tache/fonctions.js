let notes = [12,14,16,18,7,7777,20];


function calculerSomme(tableau){
    let somme =0;

    for(let i=0; i< tableau.length;i++){
        somme= tableau[i]+ somme;
    }
    return somme;
}

function calculerMoyenne(tableau){
    let moyenne = calculerSomme(tableau)/tableau.length;
    return moyenne;
}


function trouverMax(tableau){
    let max = tableau[0];

    for(let i=0; i<tableau.length; i++){
        if(tableau[i]> max){
            max = tableau[i];
        }
    }
    return max;
}

console.log("la somme est:  "+ calculerSomme(notes));
console.log("la Moyenne est:  "+ calculerMoyenne(notes).toFixed(2));
console.log("max  est:  "+ trouverMax(notes));