import { Head, Link } from '@inertiajs/react';
//import { Link } from '@inertiajs/react';
import { useState, useEffect } from 'react';
// import { useNavigate } from "react-router-dom";
import axios from 'axios';
import Cart from './Cart';
import Login from './Auth/Login';
//import Product  from './products';

/*export default function Shop({ auth }) {
    //  const navigate = useNavigate();
    const [products, setProducts] = useState([]);*/

export default function Shop() {  // ← { auth } HATAYA
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [user, setUser] = useState(null);  // ← Manual user state

  
 /*   useEffect(() => {
    axios.get('/products').then(res => setProducts(res.data));
}, []);

const addToCart = (productId, quantity = 1) => {
    axios.post('/cart/items', { product_id: productId, quantity })
        .then(() => location.href = "/login")
        .catch(err => console.log(err.response?.status, err.response?.data));
};*/
useEffect(() => {
    axios.get('/api/products').then(res => setProducts(res.data));
}, []);

const addToCart = async (productId, quantity = 1) => {
    //if (product?.id) return alert('Invalid product');

    try {
        // Check if user is logged in
        const authResponse = await axios.get('/api/user');
        
        // User logged in → Add to cart → Redirect to /cart
        await axios.post('/api/cart/items', { product_id: productId, quantity });
        location.href = '/cart';
        
    } catch (error) {
        // Not logged in → Redirect to login
        if (error.response?.status === 401 || error.response?.status === 419) {
            location.href = '/login';
        } else {
            alert('Error: ' + (error.response?.data?.message || 'Try again'));
        }
    }
};

// const addToCart = async (product) => {
//     if (!product?.id) return;
//     axios.post('/api/cart/items', { 
//         product_id: product.id,
//         quantity: 1 
//     })
//     .then(() => {
//         window.location.href = '/cart';
//     })
//     .catch(err => {
//         alert('Error: ' + err.response?.data?.message);
//     });
// };

    return (
        <>
            <Head title="Shop" />
            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    { <div className="mb-6">
                        <Link href="/login" className="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            User  Login
                        </Link>
                    </div> }
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {products.map(product => (
                            <div key={product?.id} className="bg-white p-6 rounded-lg shadow">
                                <h3 className="text-xl font-bold mb-2">{product.name}</h3>
                                <p className="text-2xl font-semibold text-green-600 mb-4">${product.price}</p>
                                <p className="text-sm text-gray-600 mb-4">Stock: {product.stock_quantity}</p>
                                <button
                                    onClick={() => addToCart(product?.id)}
                                    className="w-full bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600"
                                    disabled={product.stock_quantity === 0}
                                >
                                    Add to Cart
                                </button>
                            </div>
                            
                        ))}
                    </div>
                </div>
            </div>
        </>
    );
}
