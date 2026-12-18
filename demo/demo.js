(function(){
'use strict';
var products=[
{id:1,name:'Рюкзак NORDEN Trail 38',cat:'Рюкзаки',price:12990,tag:'Бестселлер',image:'https://images.unsplash.com/photo-1678084559483-65e6ba4d9aba?auto=format&fit=crop&w=900&q=85'},
{id:2,name:'Палатка NORDEN Forest 2',cat:'Палатки',price:18990,tag:'Для двоих',image:'https://images.unsplash.com/photo-1631740694409-580a251e4ab8?auto=format&fit=crop&w=900&q=85'},
{id:3,name:'Ботинки NORDEN Summit',cat:'Обувь',price:11490,tag:'Треккинг',image:'https://images.unsplash.com/photo-1689163745514-ecca45d51f0e?auto=format&fit=crop&w=900&q=85'},
{id:4,name:'Горелка NORDEN Campfire',cat:'Кемпинг',price:3490,tag:'Лёгкий вес',image:'https://images.unsplash.com/photo-1742799050770-8073eac5304a?auto=format&fit=crop&w=900&q=85'},
{id:5,name:'Рюкзак NORDEN Ridge 55',cat:'Рюкзаки',price:16990,tag:'Большой маршрут',image:'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85'},
{id:6,name:'Спальный мешок NORDEN Alpine',cat:'Палатки',price:8990,tag:'3 сезона',image:'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=900&q=85'},
{id:7,name:'Термобутылка NORDEN Steel 750',cat:'Кемпинг',price:2190,tag:'Сталь',image:'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=85'},
{id:8,name:'Палки NORDEN Trek',cat:'Кемпинг',price:4290,tag:'Пара',image:'https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=900&q=85'}
];
var state={filter:'all',search:'',cart:[]};
try{state.cart=JSON.parse(localStorage.getItem('nordenDemoCart')||'[]')}catch(e){state.cart=[]}
var $=function(s){return document.querySelector(s)};
var money=function(n){return n.toLocaleString('ru-RU')+' ₽'};
var toastTimer;
function toast(message){var el=$('#toast');el.textContent=message;el.classList.add('show');clearTimeout(toastTimer);toastTimer=setTimeout(function(){el.classList.remove('show')},2400)}
function renderProducts(){
 var list=products.filter(function(p){return(state.filter==='all'||p.cat===state.filter)&&p.name.toLowerCase().indexOf(state.search.toLowerCase())!==-1});
 $('#products').innerHTML=list.length?list.map(function(p){return '<article class="product"><a class="product-image" href="#contact"><img src="'+p.image+'" alt="'+p.name+'" loading="lazy"><span class="product-tag">'+p.tag+'</span></a><div class="product-body"><div class="product-category">'+p.cat+'</div><h3>'+p.name+'</h3><div class="product-bottom"><strong class="product-price">'+money(p.price)+'</strong><button class="add" type="button" data-add="'+p.id+'" aria-label="Добавить в корзину">+</button></div></div></article>'}).join(''):'<p class="empty">По вашему запросу ничего не найдено.</p>';
}
function save(){localStorage.setItem('nordenDemoCart',JSON.stringify(state.cart));renderCart()}
function renderCart(){
 var count=state.cart.reduce(function(sum,item){return sum+item.qty},0),total=0;
 $('#cartCount').textContent=count;
 $('#cartItems').innerHTML=state.cart.length?state.cart.map(function(line){var p=products.find(function(x){return x.id===line.id});if(!p)return '';total+=p.price*line.qty;return '<div class="cart-line"><img src="'+p.image+'" alt=""><div><h4>'+p.name+'</h4><p>'+money(p.price)+' × '+line.qty+'</p><button data-remove="'+p.id+'" type="button">Убрать</button></div><b>'+money(p.price*line.qty)+'</b></div>'}).join(''):'<p class="empty">Корзина пока пустая. Самое время выбрать снаряжение.</p>';
 $('#cartTotal').textContent=money(total);
}
function openCart(){ $('#cartDrawer').classList.add('open');$('#backdrop').classList.add('open');$('#cartDrawer').setAttribute('aria-hidden','false')}
function closeCart(){ $('#cartDrawer').classList.remove('open');$('#backdrop').classList.remove('open');$('#cartDrawer').setAttribute('aria-hidden','true')}
$('#filters').addEventListener('click',function(e){var b=e.target.closest('[data-filter]');if(!b)return;state.filter=b.dataset.filter;document.querySelectorAll('.filter').forEach(function(x){x.classList.toggle('active',x===b)});renderProducts()});
$('#search').addEventListener('input',function(e){state.search=e.target.value;renderProducts()});
$('#products').addEventListener('click',function(e){var b=e.target.closest('[data-add]');if(!b)return;var id=Number(b.dataset.add),line=state.cart.find(function(x){return x.id===id});if(line)line.qty++;else state.cart.push({id:id,qty:1});save();toast('Добавлено в корзину');});
$('#cartItems').addEventListener('click',function(e){var b=e.target.closest('[data-remove]');if(!b)return;state.cart=state.cart.filter(function(x){return x.id!==Number(b.dataset.remove)});save()});
$('#cartOpen').addEventListener('click',openCart);$('#cartClose').addEventListener('click',closeCart);$('#backdrop').addEventListener('click',closeCart);
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeCart()});
$('#checkout').addEventListener('click',function(){if(!state.cart.length){toast('Корзина пустая');return}toast('Демо-заказ оформлен. Реальная отправка отключена.');state.cart=[];save();closeCart()});
$('#contactForm').addEventListener('submit',function(e){e.preventDefault();toast('Спасибо! Демо-форма заполнена.');e.target.reset()});
$('#burger').addEventListener('click',function(){$('#nav').classList.toggle('open')});
document.querySelectorAll('#nav a').forEach(function(a){a.addEventListener('click',function(){$('#nav').classList.remove('open')})});
document.querySelectorAll('img').forEach(function(img){img.addEventListener('error',function(){img.style.opacity='.2'})});
renderProducts();renderCart();
})();