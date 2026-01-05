import { Head, Link } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import axios from 'axios';

export default function Checkout() {
    const [cart, setCart] = useState(null);
    const [loading, setLoading] = useState(true);
    const [formData, setFormData] = useState({
        name: '',
        email: '',
        phone: '',
        address: '',
        city: '',
        pincode: ''
    });

    useEffect(() => {
        axios.get('/cart')
            .then(res => {
                setCart(res.data);
                setLoading(false);
            });
    }, []);

    const handleSubmit = (e) => {
        e.preventDefault();
        setLoading(true);

        axios.post('/api/orders/checkout', {
            ...formData,
            cart_items: cart.items
        }).then(res => {
            location.href = `/order-success/${res.data.order_id}`;
        }).catch(err => {
            alert('Order failed: ' + (err.response?.data?.message || 'Try again'));
            setLoading(false);
        });
    };

    if (loading || !cart) {
        return <div className="min-h-screen flex items-center justify-center">Loading...</div>;
    }

    const total = cart.items.reduce((sum, item) => 
        sum + (item.quantity * item.unit_price), 0
    );

    return (
        <>
            <Head title="Checkout" />
            <div className="min-h-screen bg-gray-50 py-12">
                <div className="max-w-4xl mx-auto px-4">
                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        {/* Order Summary */}
                        <div className="bg-white p-8 rounded-xl shadow-lg">
                            <h2 className="text-2xl font-bold mb-6">Order Summary</h2>
                            <div className="space-y-3 mb-6">
                                {cart.items.map(item => (
                                    <div key={item.id} className="flex justify-between py-2">
                                        <span>{item.product?.name} × {item.quantity}</span>
                                        <span>₹{(item.quantity * item.unit_price).toFixed(2)}</span>
                                    </div>
                                ))}
                            </div>
                            <div className="border-t pt-4">
                                <div className="text-xl font-bold text-right">
                                    Total: ₹{total.toFixed(2)}
                                </div>
                            </div>
                        </div>

                        {/* Order Form */}
                        <div className="bg-white p-8 rounded-xl shadow-lg">
                            <h2 className="text-2xl font-bold mb-6">Shipping Details</h2>
                            <form onSubmit={handleSubmit} className="space-y-4">
                                <input
                                    type="text"
                                    placeholder="Full Name *"
                                    value={formData.name}
                                    onChange={(e) => setFormData({...formData, name: e.target.value})}
                                    required
                                    className="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                />
                                
                                <input
                                    type="email"
                                    placeholder="Email *"
                                    value={formData.email}
                                    onChange={(e) => setFormData({...formData, email: e.target.value})}
                                    required
                                    className="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                />
                                
                                <div className="grid grid-cols-2 gap-4">
                                    <input
                                        type="tel"
                                        placeholder="Phone *"
                                        value={formData.phone}
                                        onChange={(e) => setFormData({...formData, phone: e.target.value})}
                                        required
                                        className="p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                    />
                                    <input
                                        type="text"
                                        placeholder="Pincode *"
                                        value={formData.pincode}
                                        onChange={(e) => setFormData({...formData, pincode: e.target.value})}
                                        required
                                        className="p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                    />
                                </div>

                                <textarea
                                    placeholder="Full Address *"
                                    value={formData.address}
                                    onChange={(e) => setFormData({...formData, address: e.target.value})}
                                    rows="4"
                                    required
                                    className="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 resize-none"
                                />

                                <input
                                    placeholder="City *"
                                    value={formData.city}
                                    onChange={(e) => setFormData({...formData, city: e.target.value})}
                                    required
                                    className="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                />

                                <div className="flex space-x-4 pt-4">
                                    <Link 
                                        href="/cart" 
                                        className="flex-1 bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg font-semibold text-center"
                                    >
                                        ← Back to Cart
                                    </Link>
                                    <button
                                        type="submit"
                                        disabled={loading}
                                        className="flex-1 bg-green-600 hover:bg-green-700 disabled:bg-green-400 text-white px-6 py-3 rounded-lg font-semibold shadow-lg"
                                    >
                                        {loading ? 'Processing...' : `Place Order → ₹${total.toFixed(2)}`}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
