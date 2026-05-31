<template>
  <div class="container" style="padding: 20px; font-family: Arial, sans-serif;">
    <h2>Inventario de Productos</h2>
    
    <table border="1" width="100%" style="margin-bottom: 20px; text-align: left; border-collapse: collapse;">
      <thead>
        <tr style="background-color: #f2f2f2;">
          <th style="padding: 8px;">ID</th>
          <th style="padding: 8px;">Producto</th>
          <th style="padding: 8px;">Precio</th>
          <th style="padding: 8px;">Stock Actual</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.id">
          <td style="padding: 8px;">{{ product.id }}</td>
          <td style="padding: 8px;">{{ product.name }}</td>
          <td style="padding: 8px;">${{ product.price }}</td>
          <td style="padding: 8px; font-weight: bold;" :style="{ color: product.stock === 0 ? 'red' : 'green' }">
            {{ product.stock }}
          </td>
        </tr>
      </tbody>
    </table>

    <hr />

    <h2>Registrar Nueva Venta</h2>
    <form @submit.prevent="submitSale" style="max-width: 400px;">
      <div style="margin-bottom: 10px;">
        <label style="display: block; margin-bottom: 5px;">Seleccionar Producto:</label>
        <select v-model="form.product_id" style="width: 100%; padding: 8px;" required>
          <option value="" disabled>Seleccione un producto</option>
          <option v-for="product in products" :key="product.id" :value="product.id" :disabled="product.stock === 0">
            {{ product.name }} (${{ product.price }}) - Stock: {{ product.stock }}
          </option>
        </select>
      </div>

      <div style="margin-bottom: 10px;">
        <label style="display: block; margin-bottom: 5px;">Cantidad:</label>
        <input type="number" v-model.number="form.quantity" min="1" style="width: 95%; padding: 8px;" required />
      </div>

      <button type="submit" style="padding: 10px 15px; background-color: #007bff; color: white; border: none; cursor: pointer;">
        Procesar Venta
      </button>
    </form>

    <p v-if="message" style="color: green; font-weight: bold; margin-top: 15px;">{{ message }}</p>
    <p v-if="errorMessage" style="color: red; font-weight: bold; margin-top: 15px;">{{ errorMessage }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const products = ref([]);
const form = ref({
  product_id: '',
  quantity: 1
});
const message = ref('');
const errorMessage = ref('');

// URL de tu API local en Laravel
const API_URL = 'http://localhost:8000/api'; 

const fetchProducts = async () => {
  try {
    const response = await fetch(`${API_URL}/products`);
    products.value = await response.json();
  } catch (error) {
    console.error("Error cargando productos:", error);
  }
};

const submitSale = async () => {
  message.value = '';
  errorMessage.value = '';

  try {
    const response = await fetch(`${API_URL}/sales`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(form.value)
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.message || 'Error en el servidor');
    }

    message.value = data.message;
    form.value.product_id = '';
    form.value.quantity = 1;
    
    // Recargar productos para actualizar el stock visible inmediatamente
    fetchProducts();

  } catch (error) {
    errorMessage.value = error.message;
  }
};

onMounted(() => {
  fetchProducts();
});
</script>