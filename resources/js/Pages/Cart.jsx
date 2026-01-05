import { Head, Link } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import Login from './Auth/Login';
import axios from 'axios';

export default function Cart({ auth }) {
    const [cart, setCart] = useState(null);
    const [loading, setLoading] = useState(false);
    const [updating, setUpdating] = useState({});

   /* useEffect(() => {
        loadCart();
    }, []);

    const loadCart = () => {
        axios.get('/cart')
            .then(res => {
                setCart(res.data);
                setLoading(false);
            })
            .catch(err => {
                console.log('Cart load error:', err);
                setLoading(false);
            });
    };*/

    
    /*const updateQuantity = (itemId, quantity) => {
        if (quantity < 1) {
            removeItem(itemId);
            return;
        }*/

    const fetchCart = async () => {
        setLoading(true);
        try {
            const res = await axios.get('/api/cart');
            setCart(res.data);
        } catch (error) {
            console.error('Cart fetch error:', error);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchCart()
    }, []);

    const updateQuantity = async (itemId, newQuantity) => {
        if (newQuantity < 1) return removeItem(itemId);
        
        try {
            await axios.patch(`/api/cart/items/${itemId}`, { quantity: newQuantity });
            await fetchCart(); // ✅ INSTANT UPDATE
        } catch (error) {
            alert('Update failed: ' + (error.response?.data?.message || 'Try again'));
        }
    };

    // const removeItem = (id) => {
    //     axios.delete(`/cart/items/${id}`);
    // };

    // setUpdating(prev => ({ ...prev, [itemId]: true }));

    // axios.patch(`/cart/items/${itemId}`, { quantity })
    //     .then(res => {
    //         setCart(prev => ({
    //             ...prev,
    //             items: prev.items.map(item => 
    //                 item.id === itemId ? res.data : item
    //             )
    //         }));
    //     })
    //     .catch(err => {
    //         console.log('Update error:', err);
    //     })
    //     .finally(() => {
    //         setUpdating(prev => ({ ...prev, [itemId]: false }));
    //     });
   

    const removeItem = async (itemId) => {
        if (!confirm('Remove this item?')) return;
        
        try {
            await axios.delete(`/api/cart/items/${itemId}`);
            await fetchCart(); // ✅ INSTANT UPDATE
        } catch (error) {
            alert('Remove failed');
        }
    };

    const calculateTotal = () => {
        return cart?.items?.reduce((sum, item) => 
            sum + (item.quantity * item.unit_price), 0
        ) || 0;
    };

    // if (loading) {
    //     return (
    //         <div className="min-h-screen bg-gray-100 flex items-center justify-center">
    //             <div className="text-xl">Loading cart...</div>
    //         </div>
    //     );
    // }

    const total = calculateTotal();

    return (
        <>
            <Head title="Cart" />
            {loading ?  <div className="min-h-screen bg-gray-100 flex items-center justify-center">
                <div className="text-xl">Loading cart...</div>
                <Link href="/shop" className="bg-blue-500 text-white px-6 py-3 rounded-xl font-semibold">
                                Continue Shopping
                            </Link>
                            <Link href="#" className="bg-blue-500 text-white px-6 py-3 rounded-xl font-semibold" onClick={() => handleLohout()}>
                                Logout
                            </Link>
            </div> :
            <div className="min-h-screen bg-gray-50 py-12">
                <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="bg-white shadow-xl rounded-lg overflow-hidden">
                        <div className="px-6 py-8 border-b border-gray-200">
                            <div className="flex justify-between items-center">
                                <div>
                                    <h1 className="text-3xl font-bold text-gray-900">
                                        Shopping Cart
                                    </h1>
                                    <p className="text-gray-600 mt-1">
                                        {cart?.items?.length || 0} items
                                    </p>
                                </div>
                                <Link 
                                    href="/shop" 
                                    className="text-blue-600 hover:text-blue-800 font-medium"
                                >
                                    ← Continue Shopping
                                </Link>
                            </div>
                        </div>

                        {cart?.items?.length === 0 ? (
                            <div className="text-center py-16">
                                <div className="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                                    <span className="text-3xl">🛒</span>
                                </div>
                                <h2 className="text-2xl font-semibold text-gray-900 mb-4">
                                    Your cart is empty
                                </h2>
                                <Link 
                                    href="/shop" 
                                    className="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition"
                                >
                                    Start Shopping
                                </Link>
                            </div>
                        ) : (
                            <>
                                <div className="overflow-x-auto">
                                    <table className="min-w-full divide-y divide-gray-200">
                                        <thead className="bg-gray-50">
                                            <tr>
                                                <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Product
                                                </th>
                                                <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Price
                                                </th>
                                                <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Quantity
                                                </th>
                                                <th className="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Subtotal
                                                </th>
                                                <th className="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                    Action
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody className="bg-white divide-y divide-gray-200">
                                            {cart?.items?.map(item => {
                                                const subtotal = item.quantity * item.unit_price;
                                                return (
                                                    <tr key={item.id} className="hover:bg-gray-50">
                                                        <td className="px-6 py-6 whitespace-nowrap">
                                                            <div className="flex items-center">
                                                                <div className="flex-shrink-0 h-16 w-16 bg-gray-200 rounded-lg flex items-center justify-center mr-4">
                                                                    <span className="text-sm font-medium">{item.product?.name?.charAt(0)}</span>
                                                                </div>
                                                                <div>
                                                                    <div className="text-sm font-semibold text-gray-900">
                                                                        {item?.product?.name}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td className="px-6 py-6 whitespace-nowrap">
                                                            <span className="text-lg font-semibold text-gray-900">
                                                                ₹{item?.unit_price}
                                                            </span>
                                                        </td>
                                                        <td className="px-6 py-6 whitespace-nowrap">
                                                            <div className="flex items-center">
                                                                <button
                                                                    onClick={() => updateQuantity(item.id, item.quantity - 1)}
                                                                    disabled={updating[item.id]}
                                                                    className="w-10 h-10 border border-gray-300 rounded-l-lg flex items-center justify-center hover:bg-gray-50 disabled:opacity-50"
                                                                >
                                                                    -
                                                                </button>
                                                                <input
                                                                    type="number"
                                                                    //  value={item.product?.name || 'Product Name'} />
                                                                    value={item?.quantity}
                                                                    onChange={(e) => updateQuantity(item.id, parseInt(e.target.value))}
                                                                    min="1"
                                                                    className="w-16 h-10 border-t border-b border-gray-300 text-center text-lg font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                                    disabled={updating[item.id]}
                                                                />
                                                                <button
                                                                    onClick={() => updateQuantity(item.id, item.quantity + 1)}
                                                                    disabled={updating[item.id]}
                                                                    className="w-10 h-10 border border-gray-300 rounded-r-lg flex items-center justify-center hover:bg-gray-50 disabled:opacity-50"
                                                                >
                                                                    +
                                                                </button>
                                                            </div>
                                                        </td>
                                                        <td className="px-6 py-6 whitespace-nowrap">
                                                            <span className="text-lg font-semibold text-gray-900">
                                                                ₹{subtotal.toFixed(2)}
                                                            </span>
                                                        </td>
                                                        <td className="px-6 py-6 whitespace-nowrap text-right text-sm font-medium">
                                                            <button
                                                                onClick={() => removeItem(item.id)}
                                                                disabled={updating[item.id]}
                                                                className="text-red-600 hover:text-red-900 disabled:opacity-50"
                                                            >
                                                                Remove
                                                            </button>
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>

                                <div className="px-6 py-8 bg-gray-50 border-t border-gray-200">
                                    <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                                        <div>
                                            <p className="text-lg text-gray-700 mb-2">
                                                Total ({cart?.items?.length} items):
                                            </p>
                                            <p className="text-3xl font-bold text-gray-900">
                                                ₹{total.toFixed(2)}
                                            </p>
                                        </div>
                                        <div className="mt-4 sm:mt-0 sm:ml-4 space-y-2 sm:space-y-0 sm:space-x-3 sm:flex sm:flex-row">
                                            <Link 
                                                href="/shop" 
                                                className="px-8 py-3 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition w-full sm:w-auto text-center"
                                            >
                                                Continue Shopping
                                            </Link>
                                            <button 
                                                onClick={() => {
                                                    // Next page - checkout
                                                    location.href = '/checkout';
                                                }}
                                                disabled={total === 0}
                                                className={`px-8 py-3 rounded-lg font-semibold transition w-full sm:w-auto text-center ${
                                                    total === 0
                                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                                        : 'bg-green-600 hover:bg-green-700 text-white shadow-lg hover:shadow-xl'
                                                }`}
                                            >
                                                Next: Checkout → ₹{total.toFixed(2)}
                                            </button>
                                            
                                        </div>
                                    </div>
                                </div>
                            </>
                        )}
                    </div>
                </div>
            </div>
            }
        </>
    );
 };
