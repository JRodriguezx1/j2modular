
const btnpropina = document.querySelector('#btnpropina') as HTMLDivElement;
const miDialogoPropina = document.querySelector('#miDialogoPropina') as HTMLDialogElement;


export function asignarpropinaEvent(){

    btnpropina?.addEventListener('click', ()=>{
        miDialogoPropina.showModal();
    })
}