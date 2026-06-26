let cart=0;

function addToCart(){
cart++;
document.getElementById('cartCount').innerText=cart;
}

function searchProducts(){
let input=document.getElementById('search').value.toLowerCase();
let cards=document.querySelectorAll('.card');
cards.forEach(card=>{
let txt=card.innerText.toLowerCase();
card.style.display=txt.includes(input)?'block':'none';
});
}

function filterProducts(){
let value=document.getElementById('filter').value;
let cards=document.querySelectorAll('.card');
cards.forEach(card=>{
card.style.display=(value==='all'||card.classList.contains(value))?'block':'none';
});  
}

function scrollToProducts(){
document.getElementById('products').scrollIntoView({behavior:'smooth'});
}

function addProductAdmin(){
let name=document.getElementById('productName').value;
if(!name) return;
let li=document.createElement('li');
li.innerHTML=name+' <button onclick="editItem(this)">Edit</button> <button onclick="deleteItem(this)">Delete</button>';
document.getElementById('adminProducts').appendChild(li);
document.getElementById('productName').value='';
}

function deleteItem(btn){
btn.parentElement.remove();
}

function editItem(btn){
let current=btn.parentElement.firstChild.textContent.trim();
let updated=prompt('Edit product name:',current);
if(updated){
btn.parentElement.childNodes[0].textContent=updated+' ';
}
}