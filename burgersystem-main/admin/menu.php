<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BURGER TIME (Alpine.js)</title>
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.17.1/dist/cdn.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    body {
      background-color: aquamarine;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      text-shadow: 1px 1px #fff;
    }

    .layout {
      display: flex;
      gap: 30px;
      justify-content: center;
      align-items: flex-start;
      flex-wrap: wrap;
    }

    .menu {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
      max-width: 900px;
    }

    .card {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      width: 250px;
      overflow: hidden;
      border: solid 1px black;
      transition: transform 0.2s;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card-content h3 {
      margin: 0;
      font-size: 1.1em;
    }

    .card-content p {
      margin: 10px 0;
      font-size: 0.95em;
      color: black;
    }

    .card-content .price {
      font-weight: bold;
      color: green;
    }

    .buy {
      background-color: orange;
      width: 100%;
      padding: 10px;
      border-radius: 25px;
      cursor: pointer;
      color: black;
      font-size: large;
      border: none;
    }

    .cart-container {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      width: 300px;
      position: sticky;
      top: 20px;
    }

    .cart-items {
      max-height: 300px;
      overflow-y: auto;
      margin-bottom: 20px;
    }

    .cart-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
      padding-bottom: 10px;
      border-bottom: 1px solid #eee;
    }

    .cart-item-info {
      flex-grow: 1;
      margin-right: 10px;
    }

    .cart-item-name {
      font-weight: bold;
      margin-bottom: 5px;
    }

    .cart-item-price {
      color: #666;
      font-size: 0.9em;
    }

    .cart-item-quantity {
      display: flex;
      align-items: center;
      margin: 5px 0;
    }

    .quantity-btn {
      width: 25px;
      height: 25px;
      border: 1px solid #ddd;
      background: #f5f5f5;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    .quantity-value {
      margin: 0 10px;
      min-width: 20px;
      text-align: center;
    }

    .cart-item-total {
      font-weight: bold;
      text-align: right;
      min-width: 60px;
    }

    .remove-item {
      color: #ff4444;
      cursor: pointer;
      font-size: 0.8em;
      margin-top: 5px;
      text-align: right;
    }

    .cart-total {
      font-weight: bold;
      text-align: right;
      font-size: 1.2em;
      padding: 10px 0;
      border-top: 2px solid #eee;
    }

    .checkout-btn {
      background-color: orange;
      color: white;
      border: none;
      padding: 10px;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
      font-weight: bold;
    }

    #cash-input {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }

    #cash-input:focus {
      outline: none;
      border-color: #ff9900;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 200;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
      background-color: white;
      margin: 10% auto;
      padding: 20px;
      width: 60%;
      max-width: 500px;
      border-radius: 10px;
    }

    .close {
      float: right;
      cursor: pointer;
      font-size: 20px;
    }

    .receipt-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 5px;
    }

    .receipt-total {
      font-weight: bold;
      border-top: 1px solid #000;
      padding-top: 10px;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<h1>OUR MENU</h1>

<div class="layout" x-data="burgerApp()">

  <!-- Menu Cards -->
  <div class="menu">
    <template x-for="item in products" :key="item.name">
      <div class="card">
        <img :src="item.img" :alt="item.name">
        <div class="card-content">
          <h3 x-text="item.name"></h3>
          <p x-text="item.desc"></p>
          <p class="price">₱<span x-text="item.price"></span></p>
          <button class="buy" @click="addToCart(item)">Add to Cart</button>
        </div>
      </div>
    </template>
  </div>

  <!-- Cart -->
  <div class="cart-container">
    <h3>Your Order</h3>
    <div class="cart-items">
      <template x-for="(item, index) in cart" :key="item.name">
        <div class="cart-item">
          <div class="cart-item-info">
            <div class="cart-item-name" x-text="item.name"></div>
            <div class="cart-item-price">₱<span x-text="item.price"></span> each</div>
            <div class="cart-item-quantity">
              <button class="quantity-btn" @click="decrease(index)">-</button>
              <span class="quantity-value" x-text="item.quantity"></span>
              <button class="quantity-btn" @click="increase(index)">+</button>
            </div>
          </div>
          <div class="cart-item-total">₱<span x-text="item.total"></span></div>
        </div>
      </template>
    </div>

    <div class="cart-total">
      Total: ₱<span x-text="total"></span>
    </div>

    <label for="cash-input">Enter Cash (₱):</label>
    <input type="number" id="cash-input" x-model.number="cash" min="0" placeholder="Enter your cash here">
    <button class="checkout-btn" @click="checkout()">Checkout</button>
  </div>

  <!-- Receipt Modal -->
  <div class="modal" x-show="showReceipt" @click.outside="closeReceipt()">
    <div class="modal-content">
      <span class="close" @click="closeReceipt()">&times;</span>
      <h2>Receipt</h2>
      <div>
        <template x-for="item in cart" :key="item.name">
          <div class="receipt-item">
            <span x-text="item.name + ' x' + item.quantity"></span>
            <span>₱<span x-text="item.total"></span></span>
          </div>
        </template>
      </div>
      <div class="receipt-total">
        Total: ₱<span x-text="total"></span><br>
        Change: ₱<span x-text="change"></span>
      </div>
      <p>Thank you for your order!</p>
    </div>
  </div>

</div>

<script>
function burgerApp() {
  return {
    products: [
      { name: 'Cheese Burger', desc: 'A cheeseburger with cheese and vegetables', price: 100, img: 'https://brookrest.com/wp-content/uploads/2020/05/AdobeStock_282247995-scaled.jpeg' },
      { name: 'Big Mac', desc: 'Two beef patties with lettuce and cheese', price: 220, img: 'https://wallpaperaccess.com/full/960318.jpg' },
      { name: 'Double Cheese Burger', desc: 'Double patty with cheese', price: 190, img: 'https://img.freepik.com/premium-photo/double-cheeseburger-with-cheese-vegetables_158863-34076.jpg' },
      { name: 'Junior Chicken', desc: 'Lightly seasoned breaded chicken patty', price: 120, img: 'https://th.bing.com/th/id/OIP.nzOw2DTZE1YhW5Kzb3fr4AAAAA?rs=1&pid=ImgDetMain' },
    ],
    cart: [],
    total: 0,
    cash: 0,
    change: 0,
    showReceipt: false,

    addToCart(item) {
      let existing = this.cart.find(i => i.name === item.name);
      if (existing) {
        existing.quantity++;
        existing.total = existing.quantity * existing.price;
      } else {
        this.cart.push({...item, quantity: 1, total: item.price});
      }
      this.calculateTotal();
      Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: item.name + ' added', showConfirmButton: false, timer: 1200 });
    },

    increase(index) {
      this.cart[index].quantity++;
      this.cart[index].total = this.cart[index].quantity * this.cart[index].price;
      this.calculateTotal();
    },

    decrease(index) {
      if (this.cart[index].quantity > 1) {
        this.cart[index].quantity--;
        this.cart[index].total = this.cart[index].quantity * this.cart[index].price;
      } else {
        this.cart.splice(index, 1);
      }
      this.calculateTotal();
    },

    calculateTotal() {
      this.total = this.cart.reduce((sum, item) => sum + item.total, 0);
    },

    checkout() {
      if (this.cart.length === 0) { Swal.fire('Error', 'Cart is empty', 'error'); return; }
      if (this.cash < this.total) { Swal.fire('Error', 'Insufficient cash', 'error'); return; }
      this.change = this.cash - this.total;
      this.showReceipt = true;
    },

    closeReceipt() {
      this.showReceipt = false;
      this.cart = [];
      this.total = 0;
      this.cash = 0;
      this.change = 0;
    }
  }
}
</script>

</body>
</html>
