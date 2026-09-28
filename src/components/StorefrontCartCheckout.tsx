import React, { useState } from 'react';
import {
  ShoppingBag,
  Trash2,
  Plus,
  Minus,
  ArrowRight,
  ArrowLeft,
  CheckCircle2,
  ShieldCheck,
  Truck,
  Phone,
  Copy,
  Check,
  CreditCard,
  MessageCircle,
  ExternalLink
} from 'lucide-react';
import { StorefrontProduct } from './CustomerStorefront';

export interface CartItem {
  id: string; // unique composite key product_id-variant_idx
  productId: number;
  productName: string;
  variantTitle?: string;
  sku: string;
  price: number;
  regularPrice?: number;
  thumb: string;
  quantity: number;
  availableStock: number;
}

export interface PlacedOrder {
  orderNumber: string;
  customerName: string;
  customerPhone: string;
  deliveryAddress: string;
  deliveryZone: 'inside_dhaka' | 'outside_dhaka';
  district?: string;
  paymentMethod: 'cod' | 'bkash_personal';
  subtotal: number;
  deliveryCharge: number;
  totalAmount: number;
  createdAt: string;
  items: CartItem[];
  customerNotes?: string;
}

// 1. Cart View Component
export function CartView({
  items,
  onUpdateQty,
  onRemoveItem,
  onClearCart,
  onProceedToCheckout,
  onContinueShopping
}: {
  items: CartItem[];
  onUpdateQty: (id: string, qty: number) => void;
  onRemoveItem: (id: string) => void;
  onClearCart: () => void;
  onProceedToCheckout: () => void;
  onContinueShopping: () => void;
}) {
  const [deliveryZone, setDeliveryZone] = useState<'inside_dhaka' | 'outside_dhaka'>('inside_dhaka');

  const subtotal = items.reduce((sum, it) => sum + it.price * it.quantity, 0);
  const deliveryCharge = subtotal >= 1500 ? 0 : (deliveryZone === 'outside_dhaka' ? 120 : 60);
  const grandTotal = subtotal + deliveryCharge;

  if (items.length === 0) {
    return (
      <div className="p-8 sm:p-12 text-center bg-white border border-slate-200 rounded-2xl max-w-lg mx-auto my-8 shadow-sm">
        <div className="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
          <ShoppingBag className="w-8 h-8" />
        </div>
        <h2 className="text-lg font-bold text-slate-800 mb-1">আপনার শপিং কার্ট খালি</h2>
        <p className="text-xs text-slate-500 mb-6 leading-relaxed">
          আমাদের খাঁটি সরিষার তেল, সুন্দরবনের মধু, গাওয়া ঘি ও বাছাইকৃত মশলার সমাহার থেকে পছন্দের খাদ্যপণ্য বেছে নিন।
        </p>
        <button
          onClick={onContinueShopping}
          className="bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-md transition-colors"
        >
          ক্যাটালগ দেখুন ও কেনাকাটা করুন &rarr;
        </button>
      </div>
    );
  }

  return (
    <div className="p-4 space-y-6">
      <div className="flex items-center justify-between pb-3 border-b border-slate-200">
        <div>
          <h1 className="text-lg sm:text-xl font-black text-slate-900 flex items-center gap-2">
            <ShoppingBag className="w-5 h-5 text-emerald-700" />
            <span>আপনার শপিং কার্ট ({items.length} টি পণ্য)</span>
          </h1>
          <p className="text-xs text-slate-500">নির্বাচিত খাঁটি খাবার ও মুদি পণ্য পর্যালোচনা করুন</p>
        </div>
        <button
          onClick={onClearCart}
          className="text-xs font-semibold text-rose-600 hover:text-rose-800 flex items-center gap-1"
        >
          <Trash2 className="w-3.5 h-3.5" />
          <span>কার্ট খালি করুন</span>
        </button>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {/* Items List */}
        <div className="lg:col-span-2 space-y-3">
          {items.map(item => (
            <div
              key={item.id}
              className="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 flex items-center gap-3 sm:gap-4 shadow-sm"
            >
              <img
                src={item.thumb}
                alt={item.productName}
                className="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-lg bg-slate-100 flex-shrink-0 border border-slate-200"
              />
              <div className="flex-1 min-w-0">
                <h3 className="text-xs sm:text-sm font-bold text-slate-800 line-clamp-1">{item.productName}</h3>
                {item.variantTitle && (
                  <span className="inline-block bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded mt-0.5">
                    {item.variantTitle}
                  </span>
                )}
                <div className="text-xs font-extrabold text-emerald-800 mt-1">
                  ৳{item.price}
                </div>
              </div>

              {/* Quantity Stepper */}
              <div className="flex items-center border border-slate-300 rounded-lg overflow-hidden bg-slate-50">
                <button
                  onClick={() => onUpdateQty(item.id, item.quantity - 1)}
                  className="px-2 py-1 text-slate-700 hover:bg-slate-200 font-bold"
                >
                  <Minus className="w-3 h-3" />
                </button>
                <span className="px-2 text-xs font-bold text-slate-900 min-w-[24px] text-center">
                  {item.quantity}
                </span>
                <button
                  onClick={() => onUpdateQty(item.id, item.quantity + 1)}
                  className="px-2 py-1 text-slate-700 hover:bg-slate-200 font-bold"
                  disabled={item.quantity >= item.availableStock}
                >
                  <Plus className="w-3 h-3" />
                </button>
              </div>

              <div className="text-right min-w-[60px]">
                <div className="text-xs sm:text-sm font-black text-emerald-800">
                  ৳{item.price * item.quantity}
                </div>
              </div>

              <button
                onClick={() => onRemoveItem(item.id)}
                className="text-slate-400 hover:text-rose-600 p-1 rounded"
                title="পণ্যটি মুছে ফেলুন"
              >
                <Trash2 className="w-4 h-4" />
              </button>
            </div>
          ))}

          <div className="flex justify-between items-center pt-2">
            <button
              onClick={onContinueShopping}
              className="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1"
            >
              <ArrowLeft className="w-3.5 h-3.5" />
              <span>আরও পণ্য যোগ করুন (Continue Shopping)</span>
            </button>
          </div>
        </div>

        {/* Order Summary Card */}
        <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
          <h2 className="text-sm font-bold text-slate-900 pb-2 border-b border-slate-200 uppercase tracking-wider">
            অর্ডার সারাংশ (Order Summary)
          </h2>

          <div className="space-y-2 text-xs text-slate-700">
            <div className="flex justify-between">
              <span>পণ্যের মোট মূল্য (Subtotal):</span>
              <span className="font-bold text-slate-900">৳{subtotal}</span>
            </div>

            {/* Delivery Zone Radio */}
            <div className="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2 mt-2">
              <span className="font-bold text-slate-800 block text-[11px]">ডেলিভারি এলাকা নির্বাচন করুন:</span>
              <label className="flex items-center justify-between text-[11px] cursor-pointer">
                <div className="flex items-center gap-1.5">
                  <input
                    type="radio"
                    name="cart_del_zone"
                    checked={deliveryZone === 'inside_dhaka'}
                    onChange={() => setDeliveryZone('inside_dhaka')}
                    className="accent-emerald-700"
                  />
                  <span>ঢাকা সিটি (২৪-৪৮ ঘণ্টা)</span>
                </div>
                <span className="font-bold text-emerald-800">৳৬০</span>
              </label>

              <label className="flex items-center justify-between text-[11px] cursor-pointer">
                <div className="flex items-center gap-1.5">
                  <input
                    type="radio"
                    name="cart_del_zone"
                    checked={deliveryZone === 'outside_dhaka'}
                    onChange={() => setDeliveryZone('outside_dhaka')}
                    className="accent-emerald-700"
                  />
                  <span>ঢাকার বাইরে (৪৮-৭২ ঘণ্টা)</span>
                </div>
                <span className="font-bold text-emerald-800">৳১২০</span>
              </label>
            </div>

            <div className="flex justify-between pt-1">
              <span>ডেলিভারি চার্জ:</span>
              <span className="font-bold text-emerald-700">
                {deliveryCharge === 0 ? 'ফ্রি ডেলিভারি' : `৳${deliveryCharge}`}
              </span>
            </div>

            <div className="flex justify-between text-slate-400 text-[11px]">
              <span>কুপন ছাড় (Discount):</span>
              <span>৳০</span>
            </div>
          </div>

          <div className="pt-3 border-t border-dashed border-slate-300 flex justify-between items-baseline">
            <span className="text-sm font-bold text-slate-900">সর্বমোট প্রদেয়:</span>
            <span className="text-lg font-black text-emerald-800">৳{grandTotal}</span>
          </div>

          <button
            onClick={onProceedToCheckout}
            className="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2"
          >
            <span>চেকআউট করুন (Proceed to Checkout)</span>
            <ArrowRight className="w-4 h-4" />
          </button>

          <div className="text-[11px] text-slate-500 text-center space-y-1 pt-1">
            <div className="flex items-center justify-center gap-1 text-emerald-700 font-semibold">
              <ShieldCheck className="w-3.5 h-3.5" />
              <span>পণ্য হাতে পেয়ে চেক করে মূল্য পরিশোধ করুন</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

// 2. One-Page Checkout View
export function CheckoutView({
  items,
  onPlaceOrder,
  onBackToCart
}: {
  items: CartItem[];
  onPlaceOrder: (order: PlacedOrder) => void;
  onBackToCart: () => void;
}) {
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [address, setAddress] = useState('');
  const [district, setDistrict] = useState('');
  const [notes, setNotes] = useState('');
  const [zone, setZone] = useState<'inside_dhaka' | 'outside_dhaka'>('inside_dhaka');
  const [paymentMethod, setPaymentMethod] = useState<'cod' | 'bkash_personal'>('cod');
  const [errorMsg, setErrorMsg] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);

  const subtotal = items.reduce((sum, it) => sum + it.price * it.quantity, 0);
  const deliveryCharge = subtotal >= 1500 ? 0 : (zone === 'outside_dhaka' ? 120 : 60);
  const grandTotal = subtotal + deliveryCharge;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');

    if (name.trim().length < 2) {
      setErrorMsg('অনুগ্রহ করে আপনার পূর্ণ নাম লিখুন।');
      return;
    }

    const cleanPhone = phone.replace(/[\s\-\(\)\+]/g, '');
    const validBanglaPhone = /^(88)?01[3-9]\d{8}$/;
    if (!validBanglaPhone.test(cleanPhone)) {
      setErrorMsg('সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 01712345678)।');
      return;
    }

    if (address.trim().length < 6) {
      setErrorMsg('অনুগ্রহ করে বিস্তারিত সঠিক ঠিকানা লিখুন (বাসা/রোড/এলাকা/উপজেলা)।');
      return;
    }

    if (zone === 'outside_dhaka' && !district.trim()) {
      setErrorMsg('অনুগ্রহ করে আপনার জেলা উল্লেখ করুন।');
      return;
    }

    setIsSubmitting(true);

    setTimeout(() => {
      const datePart = new Date().toISOString().slice(0, 10).replace(/-/g, '');
      const randomPart = Math.floor(1000 + Math.random() * 9000);
      const generatedNumber = `NAF-${datePart}-${randomPart}`;

      const newOrder: PlacedOrder = {
        orderNumber: generatedNumber,
        customerName: name.trim(),
        customerPhone: cleanPhone.startsWith('88') ? cleanPhone.substring(2) : cleanPhone,
        deliveryAddress: address.trim(),
        deliveryZone: zone,
        district: zone === 'outside_dhaka' ? district.trim() : 'Dhaka City',
        paymentMethod,
        subtotal,
        deliveryCharge,
        totalAmount: grandTotal,
        createdAt: new Date().toISOString(),
        items: [...items],
        customerNotes: notes.trim() || undefined
      };

      setIsSubmitting(false);
      onPlaceOrder(newOrder);
    }, 400);
  };

  return (
    <div className="p-4 space-y-6">
      <div className="pb-3 border-b border-slate-200">
        <h1 className="text-lg sm:text-xl font-black text-slate-900 flex items-center gap-2">
          <CreditCard className="w-5 h-5 text-emerald-700" />
          <span>নিরাপদ চেকআউট (One-Page Checkout)</span>
        </h1>
        <p className="text-xs text-slate-500">কোনো সাইন-আপ ছাড়াই মাত্র ১ মিনিটে অর্ডার সম্পন্ন করুন</p>
      </div>

      {errorMsg && (
        <div className="bg-rose-50 border border-rose-200 text-rose-800 text-xs p-3 rounded-xl">
          ⚠️ {errorMsg}
        </div>
      )}

      <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {/* Left Column: Customer and Delivery Info */}
        <div className="lg:col-span-2 space-y-4">
          <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
            <h2 className="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 pb-2 border-b border-slate-100">
              <span className="w-5 h-5 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[10px]">১</span>
              <span>আপনার তথ্য ও ঠিকানা</span>
            </h2>

            <div className="space-y-3 text-xs">
              <div>
                <label className="font-bold text-slate-800 block mb-1">আপনার পূর্ণ নাম (Full Name) *</label>
                <input
                  type="text"
                  value={name}
                  onChange={e => setName(e.target.value)}
                  placeholder="যেমন: মোঃ কামরুল হাসান"
                  className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:outline-none focus:border-emerald-600 focus:bg-white"
                  required
                />
              </div>

              <div>
                <label className="font-bold text-slate-800 block mb-1">মোবাইল নম্বর (১১ ডিজিট) *</label>
                <div className="flex border border-slate-300 rounded-lg overflow-hidden bg-slate-50">
                  <span className="bg-slate-200 text-slate-700 px-3 py-2 font-bold text-xs border-r border-slate-300">+88</span>
                  <input
                    type="tel"
                    value={phone}
                    onChange={e => setPhone(e.target.value)}
                    placeholder="01712345678"
                    className="w-full p-2.5 text-xs bg-slate-50 focus:outline-none focus:bg-white"
                    required
                  />
                </div>
              </div>

              <div>
                <label className="font-bold text-slate-800 block mb-1">ডেলিভারি এরিয়া / জোন *</label>
                <div className="grid grid-cols-2 gap-3">
                  <label className={`border rounded-xl p-3 cursor-pointer transition-all ${zone === 'inside_dhaka' ? 'border-emerald-600 bg-emerald-50/60 font-bold text-emerald-900' : 'border-slate-200'}`}>
                    <input
                      type="radio"
                      name="zone"
                      checked={zone === 'inside_dhaka'}
                      onChange={() => setZone('inside_dhaka')}
                      className="accent-emerald-700 mr-2"
                    />
                    <span>ঢাকা সিটির ভিতরে (৬০ ৳)</span>
                  </label>
                  <label className={`border rounded-xl p-3 cursor-pointer transition-all ${zone === 'outside_dhaka' ? 'border-emerald-600 bg-emerald-50/60 font-bold text-emerald-900' : 'border-slate-200'}`}>
                    <input
                      type="radio"
                      name="zone"
                      checked={zone === 'outside_dhaka'}
                      onChange={() => setZone('outside_dhaka')}
                      className="accent-emerald-700 mr-2"
                    />
                    <span>ঢাকার বাইরে (১২০ ৳)</span>
                  </label>
                </div>
              </div>

              {zone === 'outside_dhaka' && (
                <div>
                  <label className="font-bold text-slate-800 block mb-1">আপনার জেলা (District) *</label>
                  <input
                    type="text"
                    value={district}
                    onChange={e => setDistrict(e.target.value)}
                    placeholder="যেমন: চট্টগ্রাম, রাজশাহী, সিলেট..."
                    className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:outline-none focus:border-emerald-600 focus:bg-white"
                    required
                  />
                </div>
              )}

              <div>
                <label className="font-bold text-slate-800 block mb-1">সম্পূর্ণ ডেলিভারি ঠিকানা (Detailed Address) *</label>
                <textarea
                  value={address}
                  onChange={e => setAddress(e.target.value)}
                  rows={2}
                  placeholder="বাসা/হোল্ডিং নম্বর, রোড নম্বর, এলাকা, থানা ও পোস্টাল কোড লিখুন..."
                  className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:outline-none focus:border-emerald-600 focus:bg-white"
                  required
                />
              </div>

              <div>
                <label className="font-bold text-slate-600 block mb-1">ডেলিভারি নির্দেশনা বা মন্তব্য (ঐচ্ছিক)</label>
                <input
                  type="text"
                  value={notes}
                  onChange={e => setNotes(e.target.value)}
                  placeholder="যেমন: ৩টার পরে কল করবেন..."
                  className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:outline-none focus:border-emerald-600 focus:bg-white"
                />
              </div>
            </div>
          </div>

          {/* Payment Method */}
          <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-3">
            <h2 className="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2 pb-2 border-b border-slate-100">
              <span className="w-5 h-5 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[10px]">২</span>
              <span>পেমেন্ট পদ্ধতি</span>
            </h2>

            <div className="space-y-2">
              <label className={`border rounded-xl p-3 flex items-start gap-3 cursor-pointer transition-all ${paymentMethod === 'cod' ? 'border-emerald-600 bg-emerald-50/60' : 'border-slate-200'}`}>
                <input
                  type="radio"
                  name="pay_method"
                  checked={paymentMethod === 'cod'}
                  onChange={() => setPaymentMethod('cod')}
                  className="accent-emerald-700 mt-0.5"
                />
                <div>
                  <div className="text-xs font-bold text-slate-900">ক্যাশ অন ডেলিভারি (Cash on Delivery)</div>
                  <div className="text-[11px] text-slate-500">পণ্য হাতে পেয়ে চেক করে টাকা দিন। কোনো অগ্রিম পেমেন্ট লাগবে না।</div>
                </div>
              </label>

              <label className={`border rounded-xl p-3 flex items-start gap-3 cursor-pointer transition-all ${paymentMethod === 'bkash_personal' ? 'border-emerald-600 bg-emerald-50/60' : 'border-slate-200'}`}>
                <input
                  type="radio"
                  name="pay_method"
                  checked={paymentMethod === 'bkash_personal'}
                  onChange={() => setPaymentMethod('bkash_personal')}
                  className="accent-emerald-700 mt-0.5"
                />
                <div>
                  <div className="text-xs font-bold text-slate-900">বিকাশ পার্সোনাল (bKash Personal Send Money)</div>
                  <div className="text-[11px] text-slate-500">বিকাশ পার্সোনাল নম্বরে সেন্ড মানি করুন।</div>
                </div>
              </label>
            </div>
          </div>
        </div>

        {/* Right Column: Order Review */}
        <div className="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
          <div className="flex items-center justify-between pb-2 border-b border-slate-200">
            <h2 className="text-xs font-bold text-slate-900 uppercase tracking-wider">
              অর্ডারের বিবরণ
            </h2>
            <button
              type="button"
              onClick={onBackToCart}
              className="text-[11px] text-emerald-700 hover:underline font-semibold"
            >
              কার্টে পরিবর্তন &rarr;
            </button>
          </div>

          <div className="max-h-60 overflow-y-auto space-y-2.5 divide-y divide-slate-100">
            {items.map(it => (
              <div key={it.id} className="pt-2 flex items-center gap-2 text-xs">
                <img src={it.thumb} alt={it.productName} className="w-10 h-10 rounded object-cover bg-slate-100 flex-shrink-0" />
                <div className="flex-1 min-w-0">
                  <div className="font-bold text-slate-800 truncate">{it.productName}</div>
                  <div className="text-[10px] text-slate-400">
                    {it.variantTitle && `${it.variantTitle} • `}৳{it.price} &times; {it.quantity}
                  </div>
                </div>
                <div className="font-black text-slate-900">৳{it.price * it.quantity}</div>
              </div>
            ))}
          </div>

          <div className="pt-3 border-t border-slate-200 space-y-1.5 text-xs text-slate-700">
            <div className="flex justify-between">
              <span>সাবটোটাল:</span>
              <span className="font-bold">৳{subtotal}</span>
            </div>
            <div className="flex justify-between">
              <span>ডেলিভারি চার্জ:</span>
              <span className="font-bold text-emerald-700">
                {deliveryCharge === 0 ? 'ফ্রি' : `৳${deliveryCharge}`}
              </span>
            </div>
            <div className="pt-2 border-t border-dashed border-slate-300 flex justify-between items-baseline text-sm">
              <span className="font-bold text-slate-900">সর্বমোট প্রদেয়:</span>
              <span className="text-lg font-black text-emerald-800">৳{grandTotal}</span>
            </div>
          </div>

          <button
            type="submit"
            disabled={isSubmitting}
            className="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-black text-sm py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 disabled:opacity-50"
          >
            <CheckCircle2 className="w-4 h-4 text-emerald-300" />
            <span>{isSubmitting ? 'অর্ডার প্রক্রিয়াকরণ হচ্ছে...' : 'অর্ডার নিশ্চিত করুন (Confirm Order)'}</span>
          </button>

          <div className="text-[11px] text-slate-400 text-center">
            🔒 আপনার তথ্য নিরাপদ ও এনক্রিপ্টেড।
          </div>
        </div>
      </form>
    </div>
  );
}

// 3. Order Success View
export function OrderSuccessView({
  order,
  onContinueShopping,
  onReturnHome
}: {
  order: PlacedOrder;
  onContinueShopping: () => void;
  onReturnHome: () => void;
}) {
  const [copied, setCopied] = useState(false);

  const copyOrder = () => {
    navigator.clipboard.writeText(order.orderNumber);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  return (
    <div className="p-4 sm:p-8 max-w-2xl mx-auto space-y-6">
      <div className="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 text-center shadow-lg space-y-4">
        <div className="w-16 h-16 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto shadow-md">
          <CheckCircle2 className="w-9 h-9" />
        </div>

        <div>
          <h1 className="text-xl sm:text-2xl font-black text-slate-900">অর্ডার সফলভাবে গ্রহণ করা হয়েছে!</h1>
          <p className="text-xs sm:text-sm text-slate-500 mt-1 max-w-md mx-auto">
            ধন্যবাদ, <strong>{order.customerName}</strong>! আমাদের প্রতিনিধি খুব শীঘ্রই আপনার <strong>{order.customerPhone}</strong> নম্বরে কল করে অর্ডার নিশ্চিত করবেন।
          </p>
        </div>

        {/* Order Number Box */}
        <div className="bg-slate-50 border-2 border-dashed border-emerald-300 rounded-2xl p-4 inline-flex flex-col items-center gap-1.5">
          <span className="text-[10px] uppercase font-bold text-slate-400 tracking-wider">আপনার অর্ডার আইডি (Order ID)</span>
          <div className="flex items-center gap-2">
            <span className="text-xl font-mono font-black text-emerald-800">{order.orderNumber}</span>
            <button
              onClick={copyOrder}
              className="p-1 rounded bg-white border border-slate-300 text-slate-600 hover:bg-slate-100"
              title="কপি করুন"
            >
              {copied ? <Check className="w-3.5 h-3.5 text-emerald-600" /> : <Copy className="w-3.5 h-3.5" />}
            </button>
          </div>
          <span className="text-[11px] text-slate-400">{new Date(order.createdAt).toLocaleDateString('bn-BD')}</span>
        </div>

        {/* Delivery Timeline and Payment Notice */}
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-left pt-2">
          <div className="bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-xs">
            <div className="font-bold text-emerald-900 flex items-center gap-1.5 mb-1">
              <Truck className="w-4 h-4 text-emerald-700" />
              <span>ডেলিভারি সময়সীমা</span>
            </div>
            <p className="text-[11px] text-slate-600">
              {order.deliveryZone === 'inside_dhaka'
                ? 'ঢাকা সিটিতে ২৪-৪৮ ঘণ্টার মধ্যে হোম ডেলিভারি।'
                : '৪৮-৭২ ঘণ্টার মধ্যে দেশের যেকোনো জেলা বা উপজেলায় নিরাপদ হোম ডেলিভারি।'}
            </p>
          </div>

          <div className="bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-xs">
            <div className="font-bold text-emerald-900 flex items-center gap-1.5 mb-1">
              <CreditCard className="w-4 h-4 text-emerald-700" />
              <span>পেমেন্ট নির্দেশনা</span>
            </div>
            <p className="text-[11px] text-slate-600">
              {order.paymentMethod === 'bkash_personal'
                ? 'বিকাশ পার্সোনাল নম্বরে সেন্ড মানি করে TrxID সংরক্ষণ করুন।'
                : `ক্যাশ অন ডেলিভারি: পণ্য দেখে মোট ৳${order.totalAmount} ডেলিভারিম্যানকে দিন।`}
            </p>
          </div>
        </div>

        {/* Items Summary */}
        <div className="border border-slate-200 rounded-xl p-4 text-left space-y-3">
          <h3 className="text-xs font-bold text-slate-800 uppercase tracking-wider pb-1 border-b border-slate-100">
            অর্ডারকৃত পণ্য তালিকা
          </h3>
          <div className="space-y-2 text-xs">
            {order.items.map(it => (
              <div key={it.id} className="flex justify-between items-center">
                <div>
                  <span className="font-semibold text-slate-800">{it.productName}</span>
                  {it.variantTitle && <span className="text-slate-400 text-[10px] ml-1">({it.variantTitle})</span>}
                  <span className="text-slate-400 text-[11px] ml-1">&times; {it.quantity}</span>
                </div>
                <span className="font-bold text-slate-900">৳{it.price * it.quantity}</span>
              </div>
            ))}

            <div className="pt-2 border-t border-slate-100 text-[11px] space-y-1 text-slate-500">
              <div className="flex justify-between">
                <span>সাবটোটাল:</span>
                <span>৳{order.subtotal}</span>
              </div>
              <div className="flex justify-between">
                <span>ডেলিভারি চার্জ:</span>
                <span>৳{order.deliveryCharge}</span>
              </div>
              <div className="flex justify-between font-black text-sm text-emerald-800 pt-1 border-t border-dashed">
                <span>মোট বিল:</span>
                <span>৳{order.totalAmount}</span>
              </div>
            </div>
          </div>
        </div>

        {/* Customer Address */}
        <div className="text-left text-xs bg-slate-50 p-3 rounded-xl border border-slate-200">
          <div className="font-bold text-slate-700 mb-0.5">ডেলিভারি ঠিকানা:</div>
          <div className="text-slate-600">{order.deliveryAddress} ({order.district || order.deliveryZone})</div>
        </div>

        {/* Action Buttons */}
        <div className="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
          <button
            onClick={onContinueShopping}
            className="w-full sm:w-auto bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-md transition-colors"
          >
            আরও কেনাকাটা করুন (Shop More)
          </button>
          <button
            onClick={onReturnHome}
            className="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-6 py-2.5 rounded-xl transition-colors"
          >
            হোমপেজে ফিরে যান
          </button>
        </div>
      </div>
    </div>
  );
}

// 4. Quick Order 1-Click Modal Component
export function QuickOrderModal({
  product,
  variantIdx = 0,
  initialQty = 1,
  isOpen,
  onClose,
  onOrderPlaced
}: {
  product: StorefrontProduct;
  variantIdx?: number;
  initialQty?: number;
  isOpen: boolean;
  onClose: () => void;
  onOrderPlaced: (order: PlacedOrder) => void;
}) {
  const [qty, setQty] = useState(initialQty);
  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [address, setAddress] = useState('');
  const [zone, setZone] = useState<'inside_dhaka' | 'outside_dhaka'>('inside_dhaka');
  const [errorMsg, setErrorMsg] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);

  if (!isOpen) return null;

  const currentVariant = product.variants && product.variants.length > 0 ? product.variants[variantIdx] : null;
  const unitPrice = currentVariant
    ? (currentVariant.discount_price ?? currentVariant.price)
    : (product.discount_price ?? product.regular_price);

  const subtotal = unitPrice * qty;
  const deliveryCharge = zone === 'outside_dhaka' ? 120 : 60;
  const grandTotal = subtotal + deliveryCharge;

  const handleQuickSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setErrorMsg('');

    if (name.trim().length < 2) {
      setErrorMsg('অনুগ্রহ করে আপনার নাম লিখুন।');
      return;
    }

    const cleanPhone = phone.replace(/[\s\-\(\)\+]/g, '');
    if (!/^(88)?01[3-9]\d{8}$/.test(cleanPhone)) {
      setErrorMsg('সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 01712345678)।');
      return;
    }

    if (address.trim().length < 6) {
      setErrorMsg('অনুগ্রহ করে বিস্তারিত ঠিকানা লিখুন।');
      return;
    }

    setIsSubmitting(true);

    setTimeout(() => {
      const datePart = new Date().toISOString().slice(0, 10).replace(/-/g, '');
      const randomPart = Math.floor(1000 + Math.random() * 9000);
      const generatedNumber = `NAF-${datePart}-${randomPart}`;

      const newOrder: PlacedOrder = {
        orderNumber: generatedNumber,
        customerName: name.trim(),
        customerPhone: cleanPhone.startsWith('88') ? cleanPhone.substring(2) : cleanPhone,
        deliveryAddress: address.trim(),
        deliveryZone: zone,
        district: zone === 'outside_dhaka' ? 'Outside Dhaka' : 'Dhaka City',
        paymentMethod: 'cod',
        subtotal,
        deliveryCharge,
        totalAmount: grandTotal,
        createdAt: new Date().toISOString(),
        items: [
          {
            id: `${product.id}-${currentVariant ? variantIdx : 'm'}`,
            productId: product.id,
            productName: product.name,
            variantTitle: currentVariant?.title ?? product.weight,
            sku: currentVariant?.sku ?? product.sku,
            price: unitPrice,
            thumb: product.images[0],
            quantity: qty,
            availableStock: currentVariant ? currentVariant.stock : product.stock_quantity
          }
        ]
      };

      setIsSubmitting(false);
      onClose();
      onOrderPlaced(newOrder);
    }, 300);
  };

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div onClick={onClose} className="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" />
      <div className="relative bg-white rounded-2xl max-w-md w-full shadow-2xl z-10 overflow-hidden border border-emerald-200">
        <div className="bg-emerald-700 text-white p-4 flex items-center justify-between">
          <div className="flex items-center gap-2 font-bold text-sm">
            <span>⚡ সরাসরি এক-ক্লিক অর্ডার (Quick Order)</span>
          </div>
          <button onClick={onClose} className="text-white/80 hover:text-white text-lg">&times;</button>
        </div>

        <form onSubmit={handleQuickSubmit} className="p-4 space-y-3.5">
          {/* Product Mini Row */}
          <div className="bg-slate-50 border border-slate-200 rounded-xl p-2.5 flex items-center gap-3">
            <img src={product.images[0]} alt={product.name} className="w-12 h-12 object-cover rounded-lg bg-white border border-slate-200" />
            <div className="flex-1 min-w-0">
              <div className="text-xs font-bold text-slate-800 truncate">{product.name}</div>
              <div className="text-[11px] text-emerald-700 font-bold">
                {currentVariant ? currentVariant.title : product.weight} • ৳{unitPrice}
              </div>
            </div>

            <div className="flex items-center border border-slate-300 rounded-lg overflow-hidden bg-white">
              <button
                type="button"
                onClick={() => setQty(Math.max(1, qty - 1))}
                className="px-2 py-1 text-slate-700 hover:bg-slate-100 font-bold text-xs"
              >
                -
              </button>
              <span className="px-2 text-xs font-bold text-slate-900">{qty}</span>
              <button
                type="button"
                onClick={() => setQty(qty + 1)}
                className="px-2 py-1 text-slate-700 hover:bg-slate-100 font-bold text-xs"
              >
                +
              </button>
            </div>
          </div>

          {errorMsg && (
            <div className="bg-rose-50 border border-rose-200 text-rose-800 text-xs p-2 rounded-lg">
              ⚠️ {errorMsg}
            </div>
          )}

          <div className="space-y-2 text-xs">
            <div>
              <label className="font-bold text-slate-700 block mb-0.5">আপনার নাম *</label>
              <input
                type="text"
                value={name}
                onChange={e => setName(e.target.value)}
                placeholder="যেমন: মোঃ সাকিব আহমেদ"
                className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:outline-none focus:border-emerald-600 focus:bg-white"
                required
              />
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-0.5">মোবাইল নম্বর (১১ ডিজিট) *</label>
              <input
                type="tel"
                value={phone}
                onChange={e => setPhone(e.target.value)}
                placeholder="01712345678"
                className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:outline-none focus:border-emerald-600 focus:bg-white"
                required
              />
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-0.5">সম্পূর্ণ ঠিকানা *</label>
              <textarea
                value={address}
                onChange={e => setAddress(e.target.value)}
                rows={2}
                placeholder="বাসা/রোড নম্বর, এলাকা, থানা/উপজেলা..."
                className="w-full bg-slate-50 border border-slate-300 rounded-lg p-2 focus:outline-none focus:border-emerald-600 focus:bg-white"
                required
              />
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-0.5">ডেলিভারি এলাকা *</label>
              <div className="grid grid-cols-2 gap-2">
                <label className={`border rounded-lg p-2 text-[11px] cursor-pointer ${zone === 'inside_dhaka' ? 'border-emerald-600 bg-emerald-50 font-bold text-emerald-800' : 'border-slate-200'}`}>
                  <input
                    type="radio"
                    checked={zone === 'inside_dhaka'}
                    onChange={() => setZone('inside_dhaka')}
                    className="accent-emerald-700 mr-1.5"
                  />
                  <span>ঢাকা সিটি (৬০ ৳)</span>
                </label>
                <label className={`border rounded-lg p-2 text-[11px] cursor-pointer ${zone === 'outside_dhaka' ? 'border-emerald-600 bg-emerald-50 font-bold text-emerald-800' : 'border-slate-200'}`}>
                  <input
                    type="radio"
                    checked={zone === 'outside_dhaka'}
                    onChange={() => setZone('outside_dhaka')}
                    className="accent-emerald-700 mr-1.5"
                  />
                  <span>ঢাকার বাইরে (১২০ ৳)</span>
                </label>
              </div>
            </div>
          </div>

          {/* Pricing Row */}
          <div className="bg-slate-50 p-2.5 rounded-xl border border-slate-200 text-xs flex justify-between items-center">
            <div>
              <span className="text-slate-500">পণ্য: ৳{subtotal} + ডেলিভারি: ৳{deliveryCharge}</span>
              <div className="font-bold text-emerald-900">ক্যাশ অন ডেলিভারি</div>
            </div>
            <div className="text-right">
              <span className="text-[10px] text-slate-400 block">মোট বিল</span>
              <span className="text-base font-black text-emerald-800">৳{grandTotal}</span>
            </div>
          </div>

          <button
            type="submit"
            disabled={isSubmitting}
            className="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm py-2.5 rounded-xl shadow-md transition-all disabled:opacity-50"
          >
            {isSubmitting ? 'অর্ডার হচ্ছে...' : 'অর্ডার নিশ্চিত করুন (Confirm Order)'}
          </button>
        </form>
      </div>
    </div>
  );
}
