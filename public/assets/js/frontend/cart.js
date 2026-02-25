document.addEventListener("DOMContentLoaded",()=>{

/* UPDATE QTY */
document.querySelectorAll(".qtyInput").forEach(input=>{
    input.addEventListener("change", function(){

        const row = this.closest("tr");
        const id = row.dataset.id;
        const qty = this.value;
        const token = document.querySelector('meta[name="csrf-token"]').content;

        fetch('/cart/update',{
            method:'POST',
            headers:{
                'Content-Type':'application/json',
                'X-CSRF-TOKEN':token
            },
            body:JSON.stringify({id,quantity:qty})
        })
        .then(()=>location.reload()); // simple refresh cart section
    });
});


/* REMOVE ITEM */
document.querySelectorAll(".removeBtn").forEach(btn=>{
btn.addEventListener("click",function(){

    const row=this.closest("tr");
    const id=row.dataset.id;
    const token=document.querySelector('meta[name="csrf-token"]').content;

    fetch('/cart/remove',{
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':token
        },
        body:JSON.stringify({id})
    })
    .then(()=>{
        row.remove();
    });

});
});

});
