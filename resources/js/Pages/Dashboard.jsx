import { Head, Link } from '@inertiajs/react';
import Cart from './Cart';

export default function Dashboard({ auth }) {
    const user = auth?.user;

    // ✅ NO useEffect, NO axios, NO complex logic
    // Direct props use karte hain

    // GUEST - Simple Link to Login
    if (!user) {
        return (
            <>
                <Head title="Dashboard - Login Required" />
                <div className="min-h-screen bg-gray-50 flex items-center justify-center py-12">
                    <div className="max-w-md w-full text-center">
                        <div className="mb-8">
                            <div className="text-6xl mb-4">🔐</div>
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">Login Required</h2>
                            <p className="text-xl text-gray-600 mb-8">Dashboard dekhne ke liye login karo</p>
                        </div>
                        <Link 
                            href="/login"
                            className="bg-blue-600 text-white px-10 py-4 rounded-xl font-bold text-xl shadow-lg hover:shadow-xl hover:bg-blue-700 transition-all inline-block"
                        >
                            Login Page →
                        </Link>
                    </div>
                </div>
            </>
        );
    }

    // LOGGED IN - Cart + Logout Link
    return (
        <>
            <Head title="Dashboard" />
            <div className="py-12">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Header */}
                    <div className="bg-white shadow-xl rounded-xl p-8 mb-8 flex justify-between items-center">
                        <div>
                            <h1 className="text-4xl font-bold text-gray-900">Dashboard</h1>
                            <p className="text-xl text-gray-600 mt-2">Welcome back, {user.name}!</p>
                        </div>
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            className="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all flex items-center space-x-2"
                        >
                            <span>Logout 🚪</span>
                        </Link>
                    </div>

                    {/* Your Cart */}
                    <div className="bg-white shadow-2xl rounded-2xl overflow-hidden">
                        <Cart />
                    </div>
                </div>
            </div>
        </>
    );
}
