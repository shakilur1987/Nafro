/**
 * Customer Storefront Flagship Simulator & Live View
 * Nafro BD (nafrobd.com) — Always Pure
 * Pure Bangladeshi Food & Traditional Crafts E-Commerce Platform
 */

import React, { useState, useMemo } from 'react';
import {
  ShoppingBag,
  Search,
  Menu,
  X,
  ChevronRight,
  Phone,
  ShieldCheck,
  Truck,
  CreditCard,
  CheckCircle2,
  SlidersHorizontal,
  Star,
  Sparkles,
  Filter,
  ArrowRight,
  Clock,
  Smartphone,
  Monitor,
  Tablet,
  ExternalLink,
  RotateCcw,
  Check,
  Package,
  Layers,
  Heart,
  Droplet,
  Sun,
  Flame,
  MessageCircle,
  HelpCircle,
  Info,
  Plus,
  Minus,
  Scissors
} from 'lucide-react';
import { MobileBottomNav } from './MobileBottomNav';
import {
  CartItem,
  PlacedOrder,
  CartView,
  CheckoutView,
  OrderSuccessView,
  QuickOrderModal
} from './StorefrontCartCheckout';

export interface StorefrontProduct {
  id: number;
  name: string;
  bengaliName?: string;
  slug: string;
  sku: string;
  category: string;
  categorySlug: string;
  brand: string;
  regular_price: number;
  discount_price: number | null;
  stock_quantity: number;
  stock_status: 'in_stock' | 'out_of_stock' | 'backorder';
  unit: string;
  weight?: string;
  is_featured: boolean;
  is_best_seller: boolean;
  is_new: boolean;
  short_description: string;
  full_description: string;
  images: string[];
  variants: {
    title: string;
    sku: string;
    price: number;
    discount_price: number | null;
    stock: number;
  }[];
}

export const STOREFRONT_PRODUCTS: StorefrontProduct[] = [
  {
    id: 1,
    name: 'Nafro 100% Pure Khati Gaowa Ghee (নাফরো খাঁটি গাওয়া ঘি)',
    bengaliName: 'নাফরো ১০০% খাঁটি গাওয়া ঘি',
    slug: 'nafro-khati-gaowa-ghee',
    sku: 'NAF-GHE-001',
    category: 'Pure Ghee (খাঁটি গাওয়া ঘি)',
    categorySlug: 'pure-ghee',
    brand: 'Nafro - Always Pure',
    regular_price: 1650,
    discount_price: 1550,
    stock_quantity: 35,
    stock_status: 'in_stock',
    unit: 'kg',
    weight: '1 kg',
    is_featured: true,
    is_best_seller: true,
    is_new: false,
    short_description: 'দেশি গাভীর খাঁটি দুধের মাখন থেকে ঐতিহ্যবাহী নিয়মে জ্বাল দিয়ে তৈরি দানাদার খাঁটি গাওয়া ঘি। কোনো কৃত্রিম ফ্লেভার বা রাসায়নিক নেই।',
    full_description: 'নাফরো (Nafro - Always Pure) এর খাঁটি গাওয়া ঘি চরাঞ্চলের দেশি গাভীর তাজা দুধের সর ও মাখন থেকে শতভাগ ঐতিহ্যবাহী নিয়মে প্রস্তুতকৃত। এর রাজকীয় সুবাস, চমৎকার সোনালী বর্ণ ও মোহনীয় স্বাদ প্রতিটি রান্নায় এনে দেয় অবিস্মরণীয় তৃপ্তি। রোগ প্রতিরোধ ক্ষমতা বাড়াতে এবং শিশুদের দৈহিক ও মানসিক বিকাশে অত্যন্ত উপকারী।',
    images: [
      'https://images.unsplash.com/photo-1631451095765-2c91616fc9e6?w=700&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1589927986089-35812388d1f4?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '250 gm Glass Jar', sku: 'NAF-GHE-001-250', price: 420, discount_price: 395, stock: 15 },
      { title: '500 gm Glass Jar', sku: 'NAF-GHE-001-500', price: 820, discount_price: 780, stock: 12 },
      { title: '1 kg Family Pack', sku: 'NAF-GHE-001-1KG', price: 1650, discount_price: 1550, stock: 8 }
    ]
  },
  {
    id: 2,
    name: 'Nafro Ghani Cold-Pressed Mustard Oil (নাফরো ঘানিভাঙ্গা সরিষার তেল)',
    bengaliName: 'নাফরো ১০০% খাঁটি ঘানিভাঙ্গা সরিষার তেল',
    slug: 'nafro-ghani-mustard-oil',
    sku: 'NAF-OIL-001',
    category: 'Mustard Oil (সরিষার তেল)',
    categorySlug: 'mustard-oil',
    brand: 'Nafro - Always Pure',
    regular_price: 450,
    discount_price: 420,
    stock_quantity: 50,
    stock_status: 'in_stock',
    unit: 'liter',
    weight: '1 Liter',
    is_featured: true,
    is_best_seller: true,
    is_new: false,
    short_description: 'সনাতন কাঠের ঘানিতে ভাঙানো প্রথম গ্রেডের দেশি সরিষার তেল। খাঁটি ঝাঁজ ও শতভাগ প্রাকৃতিক পুষ্টিগুণ সমৃদ্ধ।',
    full_description: 'নাফরো ঘানিভাঙ্গা সরিষার তেল সম্পূর্ণ প্রাকৃতিক কোল্ড-প্রেসড প্রক্রিয়ায় কাঠের ঘানি থেকে প্রস্তুত করা হয়। অতিরিক্ত তাপ বা রাসায়নিক প্রক্রিয়াজাতকরণ ছাড়া প্রস্তুত হওয়ায় সরিষার প্রাকৃতিক ঝাঁজ, অ্যান্টিঅক্সিডেন্ট এবং ওমেগা-৩ ফ্যাটি অ্যাসিড অটুট থাকে। দৈনন্দিন রান্নায় হার্টের সুস্বাস্থ্য রক্ষায় এবং ত্বক-চুলের যত্নে নিরাপদ।',
    images: [
      'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=700&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1620706857370-e1b9770e8bb1?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '500 ml Bottle', sku: 'NAF-OIL-001-500', price: 230, discount_price: 215, stock: 20 },
      { title: '1 Liter Bottle', sku: 'NAF-OIL-001-1L', price: 450, discount_price: 420, stock: 18 },
      { title: '2 Liter Jar', sku: 'NAF-OIL-001-2L', price: 890, discount_price: 820, stock: 8 },
      { title: '5 Liter Canister', sku: 'NAF-OIL-001-5L', price: 2150, discount_price: 2000, stock: 4 }
    ]
  },
  {
    id: 3,
    name: 'Nafro Authentic Khejur Jhola Gur (যশোরের খাঁটি খেজুরের ঝোলা গুড়)',
    bengaliName: 'যশোরের তাজা খেজুরের তরল ঝোলা গুড়',
    slug: 'nafro-khejur-jhola-gur',
    sku: 'NAF-GUR-001',
    category: 'Date Jaggery (খেজুরের গুড়)',
    categorySlug: 'date-jaggery',
    brand: 'Nafro - Always Pure',
    regular_price: 320,
    discount_price: 290,
    stock_quantity: 40,
    stock_status: 'in_stock',
    unit: 'kg',
    weight: '1 kg',
    is_featured: true,
    is_best_seller: true,
    is_new: true,
    short_description: 'যশোরের ঐতিহ্যবাহী তাজা খেজুরের রস থেকে সংগৃহীত ১০০% বিশুদ্ধ ও কোনো চিনি ছাড়া প্রাকৃতিক ঝোলা গুড়।',
    full_description: 'শীতের সকালে গাছ থেকে নামানো তাজা খেজুরের রস পরিচ্ছন্নভাবে দীর্ঘক্ষণ মৃদু আঁচে জ্বাল দিয়ে তৈরি নাফরো খাঁটি ঝোলা গুড়। কোনো প্রকার হাইড্রোস, কেমিক্যাল বা কৃত্রিম মিষ্টি ছাড়া খাঁটি স্বাদে ভরপুর। শীতের পিঠা-পুলি, পায়েস, রুটি ও মিষ্টি তৈরিতে অতুলনীয় প্রাকৃতিক সঙ্গী।',
    images: [
      'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=700&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '500 gm Glass Jar', sku: 'NAF-GUR-001-500', price: 160, discount_price: 150, stock: 20 },
      { title: '1 kg Food Grade Jar', sku: 'NAF-GUR-001-1KG', price: 320, discount_price: 290, stock: 20 }
    ]
  },
  {
    id: 4,
    name: 'Nafro Premium Khejur Patali Gur (ঐতিহ্যবাহী খাঁটি খেজুরের পাটালি গুড়)',
    bengaliName: 'খাঁটি দেশি খেজুরের দানাদার পাটালি গুড়',
    slug: 'nafro-khejur-patali-gur',
    sku: 'NAF-GUR-002',
    category: 'Date Jaggery (খেজুরের গুড়)',
    categorySlug: 'date-jaggery',
    brand: 'Nafro - Always Pure',
    regular_price: 350,
    discount_price: 320,
    stock_quantity: 30,
    stock_status: 'in_stock',
    unit: 'kg',
    weight: '1 kg',
    is_featured: false,
    is_best_seller: true,
    is_new: true,
    short_description: 'সম্পূর্ণ খাঁটি খেজুর রসের দানাদার পাটালি গুড়। মনমাতানো সুবাস ও প্রাকৃতিক গাঢ় মিষ্টি স্বাদ।',
    full_description: 'ঐতিহ্যবাহী গাছিদের দক্ষ হাতে তৈরি নাফরোর প্রিমিয়াম পাটালি গুড়। কোনো চিনি বা কৃত্রিম রং মিশ্রণ নেই। শক্ত অথচ মুখে দিলে সহজেই গলে যায়। চায়ের সাথে অথবা খালি মুখে স্বাস্থ্যকর মিষ্টি হিসেবে প্রতিদিন খাওয়ার জন্য নিখুঁত।',
    images: [
      'https://images.unsplash.com/photo-1596704017254-9b121068fb31?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '500 gm Pack', sku: 'NAF-GUR-002-500', price: 180, discount_price: 165, stock: 15 },
      { title: '1 kg Box', sku: 'NAF-GUR-002-1KG', price: 350, discount_price: 320, stock: 15 }
    ]
  },
  {
    id: 5,
    name: 'Ayesha 100% Natural Herbal Hair Oil (আয়েশা ন্যাচারাল হারবাল হেয়ার অয়েল)',
    bengaliName: 'আয়েশা ১০০% ন্যাচারাল হারবাল হেয়ার অয়েল',
    slug: 'ayesha-natural-herbal-hair-oil',
    sku: 'NAF-AYE-001',
    category: 'Ayesha Hair Oil (হারবাল হেয়ার অয়েল)',
    categorySlug: 'hair-oil',
    brand: 'Ayesha Herbal by Nafro',
    regular_price: 520,
    discount_price: 480,
    stock_quantity: 25,
    stock_status: 'in_stock',
    unit: 'bottle',
    weight: '200 ml',
    is_featured: true,
    is_best_seller: true,
    is_new: true,
    short_description: 'আমলকী, ভৃঙ্গরাজ, মেথি, শিকাকাই ও কালোজিরা সমৃদ্ধ ১০০% প্রাকৃতিক কেমিক্যালমুক্ত ভেষজ তেল।',
    full_description: 'নাফরো বিডির আয়েশা হারবাল হেয়ার অয়েল প্রাচীন আয়ুর্বেদিক ফর্মুলায় ২০টিরও বেশি খাঁটি ভেষজ উপাদান এবং কোল্ড-প্রেসড তেলের সমন্বয়ে প্রস্তুত। এটি চুলের গোড়া শক্ত করে, অকালপক্কতা রোধ করে, খুশকি দূর করে এবং নতুন চুল গজাতে অত্যন্ত কার্যকরী। নারী-পুরুষ উভয়ের জন্য সম্পূর্ণ নিরাপদ ও প্রাকৃতিক।',
    images: [
      'https://images.unsplash.com/photo-1526947425960-945c6e72858f?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '100 ml Bottle', sku: 'NAF-AYE-001-100', price: 280, discount_price: 250, stock: 15 },
      { title: '200 ml Value Pack', sku: 'NAF-AYE-001-200', price: 520, discount_price: 480, stock: 10 }
    ]
  },
  {
    id: 6,
    name: 'Nafro Sundarban Wild Raw Honey (সুন্দরবনের প্রাকৃতিক মধু)',
    bengaliName: 'সুন্দরবনের প্রাকৃতিক চাকভাঙা কাঁচা মধু',
    slug: 'nafro-sundarban-wild-honey',
    sku: 'NAF-HNY-001',
    category: 'Natural Honey (প্রাকৃতিক মধু)',
    categorySlug: 'natural-honey',
    brand: 'Nafro - Always Pure',
    regular_price: 950,
    discount_price: 880,
    stock_quantity: 28,
    stock_status: 'in_stock',
    unit: 'kg',
    weight: '1 kg',
    is_featured: true,
    is_best_seller: false,
    is_new: false,
    short_description: 'সুন্দরবনের গভীর ম্যানগ্রোভ অরণ্যের খলিসা ও গরান ফুলের চাকভাঙা খাঁটি কাঁচা মধু। কোনো তাপ বা চিনি নেই।',
    full_description: 'সুন্দরবনের বিশ্বস্ত মৌয়ালদের সহায়তায় সংগৃহীত শতভাগ অপরিশোধিত প্রাকৃতিক কাঁচা মধু। কাঁচা মধু কোনো প্রক্রিয়াজাতকরণ বা পাস্তুরায়ন ছাড়াই স্বাস্থ্যসম্মতভাবে বোতলজাত করা হয়, ফলে এনজাইম, পরাগরেণু ও ঔষধি গুণাবলি অক্ষুণ্ণ থাকে। রোগ প্রতিরোধ ক্ষমতা বাড়াতে ও ঠান্ডা-কাশিতে নিয়মিত সেব্য।',
    images: [
      'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=700&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '250 gm Glass Jar', sku: 'NAF-HNY-001-250', price: 260, discount_price: 245, stock: 12 },
      { title: '500 gm Glass Jar', sku: 'NAF-HNY-001-500', price: 490, discount_price: 460, stock: 10 },
      { title: '1 kg Family Jar', sku: 'NAF-HNY-001-1KG', price: 950, discount_price: 880, stock: 6 }
    ]
  },
  {
    id: 7,
    name: 'Nafro Hand-Woven Woolen Crocheted Shawl (হস্তশিল্পের উলেন ক্রুশেট শাল)',
    bengaliName: 'আকর্ষণীয় হাতের কাজের উলেন ক্রুশেট শাল',
    slug: 'nafro-hand-woven-woolen-shawl',
    sku: 'NAF-SHW-001',
    category: 'Traditional Shawls (হস্তশিল্পের শাল)',
    categorySlug: 'traditional-shawls',
    brand: 'Nafro Crafts',
    regular_price: 1450,
    discount_price: 1250,
    stock_quantity: 15,
    stock_status: 'in_stock',
    unit: 'piece',
    weight: 'Standard',
    is_featured: true,
    is_best_seller: true,
    is_new: true,
    short_description: 'দক্ষ হস্তশিল্প কারিগরদের নিখুঁত হাতের বুননে তৈরি নরম, উষ্ণ ও আরামদায়ক প্রিমিয়াম কোয়ালিটি উলেন শাল।',
    full_description: 'শীতের ফ্যাশনে রাজকীয় আভিজাত্য এনে দিতে নাফরোর এক্সক্লুসিভ হস্তশিল্পের উলেন ক্রুশেট শাল। প্রিমিয়াম নরম উলের সুতায় নিখুঁত ডিজাইনে প্রস্তুত। হালকা ওজনের অথচ দারুণ উষ্ণতা দিতে সক্ষম। যেকোনো উৎসব, পার্টি বা প্রাত্যহিক ব্যবহারে আকর্ষণীয় ব্যক্তিত্ব ফুটিয়ে তোলে।',
    images: [
      'https://images.unsplash.com/photo-1608256246200-53e635b5b65f?w=700&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1544816155-12df9643f363?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: 'Classic Beige Crocheted', sku: 'NAF-SHW-001-BEI', price: 1450, discount_price: 1250, stock: 8 },
      { title: 'Royal Maroon Woolen', sku: 'NAF-SHW-001-MAR', price: 1450, discount_price: 1250, stock: 7 }
    ]
  },
  {
    id: 8,
    name: 'Sanjana Exclusive Katan Silk Saree (সঞ্জনা কাত্তান সিল্ক শাড়ি)',
    bengaliName: 'সঞ্জনা প্রিমিয়াম কাত্তান সিল্ক শাড়ি',
    slug: 'sanjana-exclusive-katan-silk-saree',
    sku: 'NAF-SAR-001',
    category: 'Traditional Sarees (সিল্ক ও কাত্তান শাড়ি)',
    categorySlug: 'silk-sarees',
    brand: 'Nafro Sanjana Collection',
    regular_price: 2850,
    discount_price: 2450,
    stock_quantity: 10,
    stock_status: 'in_stock',
    unit: 'piece',
    weight: '12 Haat',
    is_featured: false,
    is_best_seller: false,
    is_new: true,
    short_description: 'প্রিমিয়াম সফট সিল্ক ও ঐতিহ্যবাহী অল-ওভার জরি বুননে প্রস্তুতকৃত আকর্ষণীয় উৎসব ও পার্টির শাড়ি।',
    full_description: 'নাফরো সঞ্জনা কালেকশনের কাত্তান সিল্ক শাড়ি অত্যন্ত সফট, পরতে আরামদায়ক এবং দীর্ঘস্থায়ী। নিখুঁত ডিজাইনার আঁচল এবং ম্যাচিং ব্লাউজ পিস সহ পূর্ণাঙ্গ ১২ হাত শাড়ি। যেকোনো সামাজিক অনুষ্ঠানে আপনার রূপ ও শালীনতায় এনে দেবে অনন্য সৌন্দর্য।',
    images: [
      'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=700&auto=format&fit=crop&q=80',
      'https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: 'Crimson Red with Gold Zari', sku: 'NAF-SAR-001-RED', price: 2850, discount_price: 2450, stock: 5 },
      { title: 'Emerald Green Festive', sku: 'NAF-SAR-001-GRN', price: 2850, discount_price: 2450, stock: 5 }
    ]
  },
  {
    id: 9,
    name: 'Nafro Cold-Pressed Extra Virgin Coconut Oil (নারকেল তেল)',
    bengaliName: 'কোল্ড প্রেসড ১০০% খাঁটি নারিকেল তেল',
    slug: 'nafro-cold-pressed-coconut-oil',
    sku: 'NAF-COC-001',
    category: 'Coconut Oil (নারকেল তেল)',
    categorySlug: 'coconut-oil',
    brand: 'Nafro - Always Pure',
    regular_price: 580,
    discount_price: 520,
    stock_quantity: 20,
    stock_status: 'in_stock',
    unit: 'liter',
    weight: '500 ml',
    is_featured: false,
    is_best_seller: false,
    is_new: false,
    short_description: 'তাজা পাকা নারিকেলের দুধ থেকে কোল্ড প্রেসড পদ্ধতিতে নিষ্কাশিত খাবার ও রূপচর্চা উভয় উপযোগী এক্সট্রা ভার্জিন তেল।',
    full_description: 'সম্পূর্ণ রাসায়নিকমুক্ত, আনরিফাইনড ও কোল্ড প্রেসড ভার্জিন কোকোনাট অয়েল। চুল ও ত্বকের গভীর যত্নে ছাড়াও স্বাস্থ্যসচেতন ব্যক্তিদের কিটো ডায়েট এবং রান্নায় সরাসরি ব্যবহারের জন্য সম্পূর্ণ নিরাপদ।',
    images: [
      'https://images.unsplash.com/photo-1526947425960-945c6e72858f?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '250 ml Glass Bottle', sku: 'NAF-COC-001-250', price: 310, discount_price: 280, stock: 10 },
      { title: '500 ml Glass Bottle', sku: 'NAF-COC-001-500', price: 580, discount_price: 520, stock: 10 }
    ]
  },
  {
    id: 10,
    name: 'Nafro Hand-Pounded Pure Turmeric & Spices (ঘরোয়া খাঁটি গুঁড়া মশলা)',
    bengaliName: 'বাছাইকৃত খাঁটি দেশি হলুদ গুঁড়া',
    slug: 'nafro-organic-turmeric-powder',
    sku: 'NAF-SPI-001',
    category: 'Organic Spices (খাঁটি মশলা)',
    categorySlug: 'organic-spices',
    brand: 'Nafro - Always Pure',
    regular_price: 240,
    discount_price: 210,
    stock_quantity: 40,
    stock_status: 'in_stock',
    unit: 'kg',
    weight: '500 gm',
    is_featured: false,
    is_best_seller: false,
    is_new: false,
    short_description: 'পাহাড় ও চরাঞ্চল থেকে সংগৃহীত খাঁটি কাঁচা হলুদ রোদে শুকিয়ে নিজস্ব মিলে ভাঙানো। কোনো কৃত্রিম রঙ বা ভেজাল নেই।',
    full_description: 'রান্নার প্রাকৃতিক উজ্জ্বল রঙ ও আসল সুবাস পেতে নাফরো হলুদ গুঁড়া অতুলনীয়। কারকিউমিন সমৃদ্ধ এই হলুদ রান্নার পাশাপাশি রোগ প্রতিরোধে হলুদ-দুধ হিসেবে নিয়মিত পানের জন্য নিরাপদ।',
    images: [
      'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?w=700&auto=format&fit=crop&q=80'
    ],
    variants: [
      { title: '250 gm Pack', sku: 'NAF-SPI-001-250', price: 110, discount_price: null, stock: 20 },
      { title: '500 gm Pack', sku: 'NAF-SPI-001-500', price: 210, discount_price: 195, stock: 20 }
    ]
  }
];

export const CATEGORIES_DATA = [
  { name: 'Pure Ghee (খাঁটি গাওয়া ঘি)', slug: 'pure-ghee', bangla: 'খাঁটি গাওয়া ঘি', count: 3, icon: Sun },
  { name: 'Mustard Oil (সরিষার তেল)', slug: 'mustard-oil', bangla: 'সরিষার তেল', count: 4, icon: Droplet },
  { name: 'Date Jaggery (খেজুরের গুড়)', slug: 'date-jaggery', bangla: 'খেজুরের গুড়', count: 4, icon: Star },
  { name: 'Ayesha Hair Oil (হারবাল হেয়ার অয়েল)', slug: 'hair-oil', bangla: 'আয়েশা হেয়ার অয়েল', count: 2, icon: Sparkles },
  { name: 'Natural Honey (প্রাকৃতিক মধু)', slug: 'natural-honey', bangla: 'প্রাকৃতিক মধু', count: 3, icon: Droplet },
  { name: 'Traditional Shawls (হস্তশিল্পের শাল)', slug: 'traditional-shawls', bangla: 'উলেন শাল ও চাদর', count: 2, icon: Scissors },
  { name: 'Traditional Sarees (কাত্তান শাড়ি)', slug: 'silk-sarees', bangla: 'সিল্ক ও কাত্তান শাড়ি', count: 2, icon: Package },
  { name: 'Organic Spices (খাঁটি মশলা)', slug: 'organic-spices', bangla: 'খাঁটি মশলা', count: 5, icon: Flame }
];

export function CustomerStorefront() {
  // Device viewport simulation
  const [viewport, setViewport] = useState<'galaxy_360' | 'iphone_390' | 'iphone_414' | 'tablet_768' | 'desktop'>('desktop');
  
  // Navigation Routing inside Storefront
  const [currentView, setCurrentView] = useState<'home' | 'shop' | 'product' | 'category' | 'search' | 'cart' | 'checkout' | 'order-success'>('home');
  const [activeProductSlug, setActiveProductSlug] = useState<string>('nafro-khati-gaowa-ghee');
  const [activeCategorySlug, setActiveCategorySlug] = useState<string>('pure-ghee');
  
  // Phase 6 Cart & Order State
  const [cartItems, setCartItems] = useState<CartItem[]>([
    {
      id: '1-1',
      productId: 1,
      productName: 'Nafro 100% Pure Khati Gaowa Ghee (নাফরো খাঁটি গাওয়া ঘি)',
      variantTitle: '500 gm Glass Jar',
      sku: 'NAF-GHE-001-500',
      price: 780,
      regularPrice: 820,
      thumb: 'https://images.unsplash.com/photo-1631451095765-2c91616fc9e6?w=700&auto=format&fit=crop&q=80',
      quantity: 1,
      availableStock: 12
    }
  ]);
  const [currentOrder, setCurrentOrder] = useState<PlacedOrder | null>(null);
  const [quickOrderState, setQuickOrderState] = useState<{
    open: boolean;
    product: StorefrontProduct | null;
    variantIdx: number;
    qty: number;
  }>({
    open: false,
    product: null,
    variantIdx: 0,
    qty: 1
  });
  const [toastMessage, setToastMessage] = useState<{ show: boolean; name: string }>({ show: false, name: '' });
  const [detailQty, setDetailQty] = useState<number>(1);
  const [selectedVariantIdx, setSelectedVariantIdx] = useState<number>(0);
  const [selectedImageIdx, setSelectedImageIdx] = useState<number>(0);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  // Search state
  const [searchQuery, setSearchQuery] = useState('');
  const [searchSubmittedQuery, setSearchSubmittedQuery] = useState('');
  const [showSuggestions, setShowSuggestions] = useState(false);

  // Shop filters state
  const [filterCategory, setFilterCategory] = useState<string>('');
  const [filterSort, setFilterSort] = useState<'default' | 'best_selling' | 'price_low' | 'price_high' | 'newest'>('default');
  const [filterInStockOnly, setFilterInStockOnly] = useState(false);
  const [filterMaxPrice, setFilterMaxPrice] = useState<number>(3000);

  // Cart operations
  const handleAddToCart = (product: StorefrontProduct, variantIdx: number = 0, quantity: number = 1) => {
    const variant = product.variants[variantIdx];
    const price = variant 
      ? (variant.discount_price ?? variant.price) 
      : (product.discount_price ?? product.regular_price);
    const regularPrice = variant ? variant.price : product.regular_price;
    const variantTitle = variant ? variant.title : undefined;
    const sku = variant ? variant.sku : product.sku;
    const availableStock = variant ? variant.stock : product.stock_quantity;
    const itemId = `${product.id}-${variantIdx}`;

    setCartItems(prev => {
      const existing = prev.find(it => it.id === itemId);
      if (existing) {
        return prev.map(it => it.id === itemId ? { ...it, quantity: it.quantity + quantity } : it);
      }
      return [
        ...prev,
        {
          id: itemId,
          productId: product.id,
          productName: product.name,
          variantTitle,
          sku,
          price,
          regularPrice,
          thumb: product.images[0],
          quantity,
          availableStock
        }
      ];
    });

    setToastMessage({ show: true, name: product.name });
    setTimeout(() => {
      setToastMessage({ show: false, name: '' });
    }, 4000);
  };

  const handleUpdateCartQty = (id: string, qty: number) => {
    if (qty <= 0) {
      handleRemoveFromCart(id);
      return;
    }
    setCartItems(prev => prev.map(it => it.id === id ? { ...it, quantity: qty } : it));
  };

  const handleRemoveFromCart = (id: string) => {
    setCartItems(prev => prev.filter(it => it.id !== id));
  };

  const handleClearCart = () => {
    setCartItems([]);
  };

  const handleOpenQuickOrder = (product: StorefrontProduct, variantIdx: number = 0, qty: number = 1) => {
    setQuickOrderState({
      open: true,
      product,
      variantIdx,
      qty
    });
  };

  const handleOrderPlaced = (order: PlacedOrder) => {
    setCurrentOrder(order);
    setCartItems([]);
    setCurrentView('order-success');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  // Sourcing current product
  const activeProduct = useMemo(() => {
    return STOREFRONT_PRODUCTS.find(p => p.slug === activeProductSlug) || STOREFRONT_PRODUCTS[0];
  }, [activeProductSlug]);

  // Real-time search suggestions query
  const searchSuggestions = useMemo(() => {
    if (!searchQuery.trim()) return [];
    const q = searchQuery.toLowerCase().trim();
    return STOREFRONT_PRODUCTS.filter(p => 
      p.name.toLowerCase().includes(q) ||
      (p.bengaliName && p.bengaliName.includes(q)) ||
      p.category.toLowerCase().includes(q) ||
      p.sku.toLowerCase().includes(q)
    ).slice(0, 5);
  }, [searchQuery]);

  // Filtered products for Shop View
  const filteredShopProducts = useMemo(() => {
    let result = [...STOREFRONT_PRODUCTS];

    if (filterCategory) {
      result = result.filter(p => p.categorySlug === filterCategory);
    }

    if (filterInStockOnly) {
      result = result.filter(p => p.stock_status === 'in_stock' && p.stock_quantity > 0);
    }

    result = result.filter(p => {
      const price = p.discount_price ?? p.regular_price;
      return price <= filterMaxPrice;
    });

    // Sorting
    switch (filterSort) {
      case 'best_selling':
        result.sort((a, b) => (b.is_best_seller ? 1 : 0) - (a.is_best_seller ? 1 : 0));
        break;
      case 'price_low':
        result.sort((a, b) => (a.discount_price ?? a.regular_price) - (b.discount_price ?? b.regular_price));
        break;
      case 'price_high':
        result.sort((a, b) => (b.discount_price ?? b.regular_price) - (a.discount_price ?? a.regular_price));
        break;
      case 'newest':
        result.sort((a, b) => (b.is_new ? 1 : 0) - (a.is_new ? 1 : 0));
        break;
      default:
        result.sort((a, b) => (b.is_featured ? 1 : 0) - (a.is_featured ? 1 : 0));
    }

    return result;
  }, [filterCategory, filterSort, filterInStockOnly, filterMaxPrice]);

  // Search Results
  const searchResults = useMemo(() => {
    if (!searchSubmittedQuery.trim()) return [];
    const q = searchSubmittedQuery.toLowerCase().trim();
    return STOREFRONT_PRODUCTS.filter(p => 
      p.name.toLowerCase().includes(q) ||
      (p.bengaliName && p.bengaliName.includes(q)) ||
      p.category.toLowerCase().includes(q) ||
      p.brand.toLowerCase().includes(q) ||
      p.sku.toLowerCase().includes(q)
    );
  }, [searchSubmittedQuery]);

  // Navigate helpers
  const goToProduct = (slug: string) => {
    setActiveProductSlug(slug);
    setSelectedVariantIdx(0);
    setSelectedImageIdx(0);
    setCurrentView('product');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const goToCategory = (slug: string) => {
    setActiveCategorySlug(slug);
    setFilterCategory(slug);
    setCurrentView('category');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleSearchSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!searchQuery.trim()) return;
    setSearchSubmittedQuery(searchQuery.trim());
    setShowSuggestions(false);
    setCurrentView('search');
  };

  // Viewport Container Widths
  const viewportWidthClass = {
    galaxy_360: 'max-w-[360px]',
    iphone_390: 'max-w-[390px]',
    iphone_414: 'max-w-[414px]',
    tablet_768: 'max-w-[768px]',
    desktop: 'max-w-7xl'
  }[viewport];

  return (
    <div className="space-y-6">
      {/* Simulator Control & Device Switcher Toolbar */}
      <div className="bg-slate-950 border border-slate-800 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4 shadow-xl">
        <div className="flex items-center gap-3">
          <div className="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-bold text-sm">
            NA
          </div>
          <div>
            <div className="flex items-center gap-2">
              <h2 className="text-sm font-bold text-white">Nafro BD (nafrobd.com) — Live Storefront</h2>
              <span className="text-[10px] bg-emerald-950 text-emerald-300 border border-emerald-800 px-2 py-0.5 rounded font-mono font-semibold">
                Always Pure
              </span>
            </div>
            <p className="text-xs text-slate-400 mt-0.5">
              Testing pure food, date jaggery, Ayesha hair oil, woolen shawls &amp; one-page checkout.
            </p>
          </div>
        </div>

        {/* Viewport Device Switcher */}
        <div className="flex items-center gap-1.5 bg-slate-900 border border-slate-800 p-1 rounded-xl">
          <span className="text-[11px] text-slate-400 px-2 font-medium">Viewport:</span>
          {[
            { id: 'galaxy_360', label: 'Galaxy (360px)', icon: Smartphone },
            { id: 'iphone_390', label: 'iPhone (390px)', icon: Smartphone },
            { id: 'iphone_414', label: 'Max (414px)', icon: Smartphone },
            { id: 'tablet_768', label: 'iPad (768px)', icon: Tablet },
            { id: 'desktop', label: 'Desktop (100%)', icon: Monitor },
          ].map(vp => {
            const Icon = vp.icon;
            const isSel = viewport === vp.id;
            return (
              <button
                key={vp.id}
                onClick={() => setViewport(vp.id as any)}
                className={`flex items-center gap-1.5 px-2.5 py-1 text-xs rounded-lg font-medium transition-all ${
                  isSel
                    ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40'
                    : 'text-slate-400 hover:text-white hover:bg-slate-800'
                }`}
              >
                <Icon className="w-3.5 h-3.5" />
                <span className="hidden sm:inline">{vp.label}</span>
              </button>
            );
          })}
        </div>
      </div>

      {/* Main Storefront Sandbox Shell */}
      <div className="flex justify-center bg-slate-950/80 p-2 sm:p-6 rounded-2xl border border-slate-800/80 min-h-[850px] shadow-2xl">
        <div className={`w-full ${viewportWidthClass} bg-slate-50 text-slate-900 rounded-xl overflow-hidden shadow-2xl transition-all duration-300 border border-slate-300 flex flex-col font-sans relative`}>
          
          {/* TOP ANNOUNCEMENT BAR */}
          <div className="bg-emerald-900 text-emerald-100 text-[11px] py-1.5 px-3 text-center flex items-center justify-between font-medium">
            <span className="truncate">🌿 Nafro - Always Pure | খাঁটি গাওয়া ঘি, ঘানিভাঙ্গা তেল, খেজুর গুড় ও হস্তশিল্প | সারাদেশে ক্যাশ অন ডেলিভারি</span>
            <span className="hidden md:inline font-mono text-[10px] text-emerald-200">হটলাইন: 01553-777879</span>
          </div>

          {/* MAIN STOREFRONT HEADER */}
          <header className="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
            <div className="px-4 py-3 flex items-center justify-between gap-3">
              {/* Left: Mobile Menu Trigger + Logo */}
              <div className="flex items-center gap-2">
                <button
                  onClick={() => setMobileMenuOpen(true)}
                  className="p-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 md:hidden"
                  aria-label="Open Navigation"
                >
                  <Menu className="w-5 h-5" />
                </button>

                <div 
                  onClick={() => { setCurrentView('home'); window.scrollTo({ top: 0, behavior: 'smooth' }); }}
                  className="flex items-center gap-2.5 cursor-pointer select-none"
                >
                  <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-700 to-green-900 text-white font-black text-base flex items-center justify-center shadow-sm border border-emerald-600/30">
                    N
                  </div>
                  <div>
                    <div className="flex items-center gap-1.5">
                      <span className="text-lg font-black text-emerald-900 tracking-tight">NAFRO</span>
                      <span className="text-[9px] font-bold bg-amber-100 text-amber-900 border border-amber-300 px-1.5 py-0.2 rounded uppercase">
                        Always Pure
                      </span>
                    </div>
                    <div className="text-[10px] text-slate-500 font-medium hidden sm:block">নাফরো — বিশুদ্ধ খাদ্য ও ঐতিহ্যবাহী পণ্য</div>
                  </div>
                </div>
              </div>

              {/* Center: Search Bar with Live Suggestions */}
              <div className="flex-1 max-w-md mx-2 relative">
                <form onSubmit={handleSearchSubmit} className="relative">
                  <input
                    type="text"
                    value={searchQuery}
                    onChange={e => {
                      setSearchQuery(e.target.value);
                      setShowSuggestions(true);
                    }}
                    onFocus={() => setShowSuggestions(true)}
                    placeholder="গাওয়া ঘি, সরিষার তেল, খেজুর গুড়, শাল খুঁজুন..."
                    className="w-full bg-slate-100 border border-slate-300 rounded-full pl-4 pr-9 py-1.5 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:border-emerald-600 focus:bg-white transition-all"
                  />
                  <button type="submit" className="absolute right-1 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-emerald-700 text-white flex items-center justify-center">
                    <Search className="w-3.5 h-3.5" />
                  </button>
                </form>

                {/* Suggestions Dropdown */}
                {showSuggestions && searchSuggestions.length > 0 && (
                  <div className="absolute top-full left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-xl z-50 overflow-hidden divide-y divide-slate-100">
                    <div className="px-3 py-1.5 bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-wider flex justify-between items-center">
                      <span>ম্যাচিং নাফরো পণ্য</span>
                      <button onClick={() => setShowSuggestions(false)} className="text-slate-400 hover:text-slate-600">&times;</button>
                    </div>
                    {searchSuggestions.map(item => (
                      <div
                        key={item.id}
                        onClick={() => {
                          setShowSuggestions(false);
                          goToProduct(item.slug);
                        }}
                        className="px-3 py-2 flex items-center gap-2.5 hover:bg-emerald-50 cursor-pointer transition-colors"
                      >
                        <img src={item.images[0]} alt={item.name} className="w-8 h-8 rounded object-cover bg-slate-100 flex-shrink-0" />
                        <div className="flex-1 min-w-0">
                          <div className="text-xs font-semibold text-slate-800 truncate">{item.name}</div>
                          <div className="text-[10px] text-emerald-700 font-bold">
                            ৳{item.discount_price ?? item.regular_price} &bull; {item.weight ?? item.unit}
                          </div>
                        </div>
                      </div>
                    ))}
                    <div 
                      onClick={() => {
                        setShowSuggestions(false);
                        setSearchSubmittedQuery(searchQuery);
                        setCurrentView('search');
                      }}
                      className="px-3 py-1.5 text-center text-xs font-semibold text-emerald-700 hover:bg-emerald-100 cursor-pointer bg-emerald-50"
                    >
                      "{searchQuery}" এর সকল ফলাফল দেখুন &rarr;
                    </div>
                  </div>
                )}
              </div>

              {/* Right: Hotline + Cart Button */}
              <div className="flex items-center gap-2">
                <a 
                  href="https://wa.me/8801553777879" 
                  target="_blank" 
                  rel="noopener noreferrer" 
                  className="hidden lg:flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold hover:bg-emerald-100 transition-colors"
                >
                  <MessageCircle className="w-3.5 h-3.5 text-emerald-700" />
                  <span>WhatsApp: 01553-777879</span>
                </a>

                <button
                  onClick={() => {
                    setCurrentView('cart');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                  className="flex items-center gap-1.5 bg-emerald-700 text-white px-3 py-1.5 rounded-full text-xs font-bold hover:bg-emerald-800 transition-colors relative shadow-sm"
                  title="শপিং কার্ট দেখুন"
                >
                  <ShoppingBag className="w-4 h-4" />
                  <span className="hidden sm:inline">কার্ট</span>
                  <span className="bg-amber-400 text-amber-950 text-[10px] font-black px-1.5 py-0.2 rounded-full min-w-[16px] text-center">
                    {cartItems.reduce((acc, it) => acc + it.quantity, 0)}
                  </span>
                </button>
              </div>
            </div>

            {/* Desktop Navigation Row */}
            <nav className="hidden md:block bg-white border-t border-slate-100 px-4">
              <div className="flex items-center gap-6 overflow-x-auto py-2 text-xs font-semibold text-slate-700">
                <button
                  onClick={() => { setCurrentView('home'); window.scrollTo({ top: 0, behavior: 'smooth' }); }}
                  className={`hover:text-emerald-700 transition-colors ${currentView === 'home' ? 'text-emerald-700 border-b-2 border-emerald-700 pb-0.5' : ''}`}
                >
                  হোম (Home)
                </button>
                <button
                  onClick={() => { setCurrentView('shop'); window.scrollTo({ top: 0, behavior: 'smooth' }); }}
                  className={`hover:text-emerald-700 transition-colors ${currentView === 'shop' ? 'text-emerald-700 border-b-2 border-emerald-700 pb-0.5' : ''}`}
                >
                  সকল পণ্য (Shop All)
                </button>
                {CATEGORIES_DATA.map(cat => (
                  <button
                    key={cat.slug}
                    onClick={() => goToCategory(cat.slug)}
                    className={`hover:text-emerald-700 transition-colors ${currentView === 'category' && activeCategorySlug === cat.slug ? 'text-emerald-700 border-b-2 border-emerald-700 pb-0.5' : ''}`}
                  >
                    {cat.bangla}
                  </button>
                ))}
                <button
                  onClick={() => {
                    setFilterSort('best_selling');
                    setCurrentView('shop');
                  }}
                  className="text-amber-800 bg-amber-50 px-2 py-0.5 rounded border border-amber-200 font-bold hover:bg-amber-100"
                >
                  স্পেশাল অফার 🔥
                </button>
              </div>
            </nav>
          </header>

          {/* MOBILE SLIDING DRAWER MENU */}
          {mobileMenuOpen && (
            <div className="fixed inset-0 z-50 flex">
              <div 
                onClick={() => setMobileMenuOpen(false)}
                className="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
              />
              <div className="relative w-72 max-w-[80%] bg-white h-full shadow-2xl z-10 flex flex-col justify-between p-4">
                <div>
                  <div className="flex items-center justify-between pb-3 border-b border-slate-200 mb-3">
                    <div className="flex items-center gap-2">
                      <div className="w-7 h-7 rounded-lg bg-emerald-700 text-white font-bold flex items-center justify-center text-xs">
                        N
                      </div>
                      <span className="text-sm font-bold text-slate-800">Nafro - Always Pure</span>
                    </div>
                    <button onClick={() => setMobileMenuOpen(false)} className="text-slate-500 hover:text-slate-800">
                      <X className="w-5 h-5" />
                    </button>
                  </div>

                  <div className="space-y-1 text-xs font-semibold">
                    <button
                      onClick={() => { setCurrentView('home'); setMobileMenuOpen(false); }}
                      className="w-full text-left px-3 py-2 rounded-lg text-slate-800 hover:bg-emerald-50 hover:text-emerald-800"
                    >
                      হোম পেজ (Home)
                    </button>
                    <button
                      onClick={() => { setCurrentView('shop'); setMobileMenuOpen(false); }}
                      className="w-full text-left px-3 py-2 rounded-lg text-slate-800 hover:bg-emerald-50 hover:text-emerald-800"
                    >
                      সকল পণ্য ক্যাটালগ (All Shop)
                    </button>
                    <button
                      onClick={() => { setCurrentView('cart'); setMobileMenuOpen(false); }}
                      className="w-full text-left px-3 py-2 rounded-lg text-emerald-800 bg-emerald-50/80 font-bold hover:bg-emerald-100 flex items-center justify-between"
                    >
                      <span>🛒 শপিং কার্ট ({cartItems.reduce((acc, it) => acc + it.quantity, 0)})</span>
                      <ChevronRight className="w-3.5 h-3.5 text-emerald-600" />
                    </button>

                    <div className="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-3 pt-3 pb-1">
                      নাফরো ক্যাটাগরি
                    </div>
                    {CATEGORIES_DATA.map(cat => (
                      <button
                        key={cat.slug}
                        onClick={() => { goToCategory(cat.slug); setMobileMenuOpen(false); }}
                        className="w-full text-left px-3 py-2 rounded-lg text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between"
                      >
                        <span>{cat.bangla}</span>
                        <ChevronRight className="w-3.5 h-3.5 text-slate-400" />
                      </button>
                    ))}
                  </div>
                </div>

                <div className="pt-3 border-t border-slate-200 text-xs">
                  <div className="text-slate-500 text-[11px] mb-1">অর্ডার ও সহায়তার হটলাইন:</div>
                  <div className="font-bold text-emerald-800 font-mono text-sm">+88 01553 777879</div>
                  <div className="text-[10px] text-slate-400 mt-0.5">ইমেইল: info.nafrobd@gmail.com</div>
                </div>
              </div>
            </div>
          )}

          {/* STOREFRONT MAIN CONTENT SWITCHER */}
          <div className="flex-1">

            {/* 1. HOMEPAGE VIEW */}
            {currentView === 'home' && (
              <div className="space-y-8 pb-10">
                {/* Hero Section */}
                <section className="bg-gradient-to-b from-emerald-50/80 via-white to-white px-4 py-8 sm:py-12 border-b border-slate-200">
                  <div className="max-w-4xl mx-auto text-center space-y-4">
                    <span className="inline-block bg-emerald-100 text-emerald-900 text-xs font-bold px-3.5 py-1 rounded-full border border-emerald-300">
                      🌿 NAFRO — ALWAYS PURE | শতভাগ খাঁটি ও বিশুদ্ধ
                    </span>
                    <h1 className="text-2xl sm:text-4xl md:text-5xl font-black text-slate-900 leading-tight">
                      খাঁটি খাদ্যপণ্য ও ঐতিহ্যবাহী <br />
                      <span className="text-emerald-700">হস্তশিল্পের বিশ্বস্ত সম্ভার</span>
                    </h1>
                    <p className="text-xs sm:text-sm text-slate-600 max-w-2xl mx-auto leading-relaxed">
                      নাফরো পিওর গাওয়া ঘি, ঘানিভাঙ্গা সরিষার তেল, যশোরের খেজুরের ঝোলা গুড়, আয়েশা হারবাল হেয়ার অয়েল এবং আকর্ষণীয় উলেন ক্রুশেট শাল। প্রতিটি পণ্যে শতভাগ বিশুদ্ধতার গ্যারান্টি।
                    </p>

                    <div className="flex flex-wrap items-center justify-center gap-3 pt-2">
                      <button
                        onClick={() => { setCurrentView('shop'); window.scrollTo({ top: 0, behavior: 'smooth' }); }}
                        className="bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-xl shadow-md transition-transform hover:-translate-y-0.5 flex items-center gap-2"
                      >
                        <span>পণ্য তালিকা দেখুন &rarr;</span>
                      </button>
                      <button
                        onClick={() => goToProduct('nafro-khati-gaowa-ghee')}
                        className="bg-white border-2 border-emerald-600 text-emerald-800 font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl hover:bg-emerald-50 transition-colors"
                      >
                        খাঁটি গাওয়া ঘি
                      </button>
                      <button
                        onClick={() => goToProduct('nafro-khejur-jhola-gur')}
                        className="bg-amber-50 border-2 border-amber-500 text-amber-900 font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl hover:bg-amber-100 transition-colors"
                      >
                        খেজুরের ঝোলা গুড়
                      </button>
                    </div>

                    {/* Trust Badges Bar */}
                    <div className="pt-4 flex flex-wrap items-center justify-center gap-3 text-[11px] font-semibold text-emerald-900">
                      <span className="flex items-center gap-1 bg-white/90 px-3 py-1 rounded-md border border-emerald-200 shadow-sm">
                        <ShieldCheck className="w-3.5 h-3.5 text-emerald-600" />
                        ১০০% খাঁটি ও নির্ভেজাল
                      </span>
                      <span className="flex items-center gap-1 bg-white/90 px-3 py-1 rounded-md border border-emerald-200 shadow-sm">
                        <Truck className="w-3.5 h-3.5 text-emerald-600" />
                        সারাদেশে ক্যাশ অন ডেলিভারি
                      </span>
                      <span className="flex items-center gap-1 bg-white/90 px-3 py-1 rounded-md border border-emerald-200 shadow-sm">
                        <CheckCircle2 className="w-3.5 h-3.5 text-emerald-600" />
                        পণ্য যাচাই করে মূল্য পরিশোধ
                      </span>
                    </div>
                  </div>
                </section>

                {/* Categories Grid */}
                <section className="px-4">
                  <div className="flex items-center justify-between mb-4">
                    <div>
                      <h2 className="text-base sm:text-lg font-bold text-slate-900">জনপ্রিয় ক্যাটাগরি</h2>
                      <p className="text-xs text-slate-500">নাফরো পিওর ফুড ও ঐতিহ্যবাহী পণ্যসমূহ</p>
                    </div>
                    <button
                      onClick={() => setCurrentView('shop')}
                      className="text-xs font-bold text-emerald-700 hover:underline flex items-center gap-1"
                    >
                      <span>সকল ক্যাটালগ</span>
                      <ChevronRight className="w-3.5 h-3.5" />
                    </button>
                  </div>

                  <div className="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-4 gap-3">
                    {CATEGORIES_DATA.map(cat => {
                      const Icon = cat.icon;
                      return (
                        <div
                          key={cat.slug}
                          onClick={() => goToCategory(cat.slug)}
                          className="bg-white border border-slate-200 rounded-xl p-3.5 text-center cursor-pointer hover:border-emerald-600 hover:shadow-md transition-all group flex flex-col items-center justify-center"
                        >
                          <div className="w-11 h-11 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mb-2 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <Icon className="w-5 h-5" />
                          </div>
                          <div className="text-xs font-bold text-slate-800 group-hover:text-emerald-800">{cat.bangla}</div>
                          <div className="text-[10px] text-slate-400 mt-0.5">{cat.count} টি পণ্য</div>
                        </div>
                      );
                    })}
                  </div>
                </section>

                {/* Featured Products */}
                <section className="px-4">
                  <div className="flex items-center justify-between mb-4">
                    <div>
                      <span className="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded">Nafro Signature</span>
                      <h2 className="text-base sm:text-lg font-bold text-slate-900 mt-1">ফিচার্ড ও সেরা খাঁটি পণ্য</h2>
                    </div>
                    <button
                      onClick={() => { setFilterSort('default'); setCurrentView('shop'); }}
                      className="text-xs font-bold text-emerald-700 hover:underline"
                    >
                      সবগুলো দেখুন &rarr;
                    </button>
                  </div>

                  <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                    {STOREFRONT_PRODUCTS.filter(p => p.is_featured).map(p => (
                      <ProductCard key={p.id} product={p} onSelect={() => goToProduct(p.slug)} onOrder={() => handleOpenQuickOrder(p, 0, 1)} />
                    ))}
                  </div>
                </section>

                {/* Best Sellers */}
                <section className="bg-slate-100/70 py-6 px-4 border-y border-slate-200">
                  <div className="flex items-center justify-between mb-4">
                    <div>
                      <span className="text-[10px] font-bold text-amber-800 bg-amber-100 px-2 py-0.5 rounded">গ্রাহকদের পছন্দের তালিকায় শীর্ষ</span>
                      <h2 className="text-base sm:text-lg font-bold text-slate-900 mt-1">সর্বাধিক বিক্রিত পণ্য</h2>
                    </div>
                    <button
                      onClick={() => { setFilterSort('best_selling'); setCurrentView('shop'); }}
                      className="text-xs font-bold text-emerald-700 hover:underline"
                    >
                      সবগুলো দেখুন &rarr;
                    </button>
                  </div>

                  <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                    {STOREFRONT_PRODUCTS.filter(p => p.is_best_seller).map(p => (
                      <ProductCard key={p.id} product={p} onSelect={() => goToProduct(p.slug)} onOrder={() => handleOpenQuickOrder(p, 0, 1)} />
                    ))}
                  </div>
                </section>

                {/* Purity Story */}
                <section className="px-4">
                  <div className="bg-gradient-to-br from-emerald-950 via-emerald-900 to-green-950 text-white rounded-2xl p-6 sm:p-8 shadow-xl">
                    <span className="text-[10px] font-bold uppercase tracking-wider bg-white/20 px-2.5 py-1 rounded">Nafro - Always Pure</span>
                    <h2 className="text-lg sm:text-2xl font-black mt-2 mb-3">কেন নাফরো (Nafro BD) এর পণ্য শতভাগ নির্ভরযোগ্য?</h2>
                    <p className="text-xs sm:text-sm text-emerald-100 leading-relaxed max-w-2xl mb-6">
                      নাফরো কোনো মধ্যস্বত্বভোগী ছাড়া সরাসরি নির্ভরযোগ্য উৎস ও সনাতন ঘানি থেকে খাদ্যপণ্য সংগ্রহ করে। আমাদের গাওয়া ঘি দেশি গাভীর দুধ থেকে ঐতিহ্যবাহী উপায়ে তৈরি, সরিষার তেল কাঠের ঘানিতে ভাঙানো এবং খেজুরের গুড় সম্পূর্ণ চিনিমুক্ত তাজা রস থেকে জ্বাল দেওয়া। এছাড়া আমাদের ঐতিহ্যবাহী শাল ও শাড়িগুলো দক্ষ কারিগরদের নিখুঁত হাতের বুননে প্রস্তুত।
                    </p>

                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3">
                      <div className="bg-white/10 rounded-xl p-3.5 border border-white/10">
                        <div className="text-emerald-300 font-black text-lg mb-1">০১</div>
                        <div className="text-xs font-bold text-white mb-0.5">সরাসরি খাঁটি উৎস</div>
                        <div className="text-[11px] text-emerald-200">গাছি, মৌয়াল ও কৃষকদের থেকে সরাসরি সংগ্রহ।</div>
                      </div>
                      <div className="bg-white/10 rounded-xl p-3.5 border border-white/10">
                        <div className="text-emerald-300 font-black text-lg mb-1">০২</div>
                        <div className="text-xs font-bold text-white mb-0.5">কোনো প্রিজারভেটিভ নেই</div>
                        <div className="text-[11px] text-emerald-200">রাসায়নিক ও কৃত্রিম গন্ধ সম্পূর্ণরূপে বর্জিত।</div>
                      </div>
                      <div className="bg-white/10 rounded-xl p-3.5 border border-white/10">
                        <div className="text-emerald-300 font-black text-lg mb-1">০৩</div>
                        <div className="text-xs font-bold text-white mb-0.5">নিখুঁত হস্তশিল্প</div>
                        <div className="text-[11px] text-emerald-200">ঐতিহ্যবাহী বুননে তৈরি আকর্ষণীয় শাল ও কাত্তান সিল্ক।</div>
                      </div>
                    </div>
                  </div>
                </section>
              </div>
            )}

            {/* 2. SHOP CATALOG VIEW */}
            {currentView === 'shop' && (
              <div className="p-4 space-y-4">
                {/* Breadcrumbs */}
                <div className="text-xs text-slate-500 flex items-center gap-1.5">
                  <span onClick={() => setCurrentView('home')} className="hover:text-emerald-700 cursor-pointer">হোম</span>
                  <span>/</span>
                  <span className="font-bold text-slate-800">নাফরো সকল পণ্য ক্যাটালগ</span>
                </div>

                {/* Filter and Product Grid Layout */}
                <div className="flex flex-col md:flex-row gap-6">
                  {/* Left Filter Sidebar */}
                  <div className="w-full md:w-60 bg-white border border-slate-200 rounded-xl p-4 space-y-4 h-fit">
                    <div className="flex items-center justify-between pb-2 border-b border-slate-200">
                      <h3 className="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                        <Filter className="w-3.5 h-3.5 text-emerald-700" />
                        ফিল্টার অপশন
                      </h3>
                      {(filterCategory || filterInStockOnly || filterSort !== 'default') && (
                        <button
                          onClick={() => {
                            setFilterCategory('');
                            setFilterInStockOnly(false);
                            setFilterSort('default');
                            setFilterMaxPrice(3000);
                          }}
                          className="text-[10px] text-red-600 hover:underline"
                        >
                          রিসেট
                        </button>
                      )}
                    </div>

                    {/* Category Filter */}
                    <div>
                      <div className="text-xs font-bold text-slate-700 mb-2">ক্যাটাগরি</div>
                      <div className="space-y-1 text-xs">
                        <label className="flex items-center gap-2 cursor-pointer py-1">
                          <input
                            type="radio"
                            name="shop_cat"
                            checked={filterCategory === ''}
                            onChange={() => setFilterCategory('')}
                            className="accent-emerald-700"
                          />
                          <span className={filterCategory === '' ? 'font-bold text-emerald-800' : 'text-slate-600'}>
                            সকল ক্যাটাগরি
                          </span>
                        </label>
                        {CATEGORIES_DATA.map(c => (
                          <label key={c.slug} className="flex items-center gap-2 cursor-pointer py-1">
                            <input
                              type="radio"
                              name="shop_cat"
                              checked={filterCategory === c.slug}
                              onChange={() => setFilterCategory(c.slug)}
                              className="accent-emerald-700"
                            />
                            <span className={filterCategory === c.slug ? 'font-bold text-emerald-800' : 'text-slate-600'}>
                              {c.bangla}
                            </span>
                          </label>
                        ))}
                      </div>
                    </div>

                    {/* Stock Filter */}
                    <div className="pt-2 border-t border-slate-100">
                      <label className="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input
                          type="checkbox"
                          checked={filterInStockOnly}
                          onChange={e => setFilterInStockOnly(e.target.checked)}
                          className="rounded text-emerald-700 focus:ring-emerald-500"
                        />
                        <span>শুধুমাত্র ইন-স্টক পণ্য</span>
                      </label>
                    </div>
                  </div>

                  {/* Right Products Area */}
                  <div className="flex-1 space-y-4">
                    {/* Top Sort & Count Bar */}
                    <div className="bg-white border border-slate-200 rounded-xl p-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                      <div className="text-slate-500">
                        মোট <strong className="text-emerald-800 font-bold">{filteredShopProducts.length}</strong> টি পণ্য পাওয়া গেছে
                      </div>

                      <div className="flex items-center gap-2">
                        <span className="text-slate-500">সর্ট করুন:</span>
                        <select
                          value={filterSort}
                          onChange={e => setFilterSort(e.target.value as any)}
                          className="bg-slate-50 border border-slate-300 rounded-lg px-2.5 py-1 text-xs text-slate-800 focus:outline-none focus:border-emerald-600"
                        >
                          <option value="default">ফিচার্ড পণ্য</option>
                          <option value="best_selling">সর্বাধিক বিক্রিত</option>
                          <option value="price_low">মূল্য: কম থেকে বেশি</option>
                          <option value="price_high">মূল্য: বেশি থেকে কম</option>
                          <option value="newest">নতুন সংযোজন</option>
                        </select>
                      </div>
                    </div>

                    {/* Grid */}
                    {filteredShopProducts.length === 0 ? (
                      <div className="p-12 text-center bg-white border border-slate-200 rounded-xl">
                        <p className="text-slate-500 text-sm mb-2">এই ফিল্টারে কোনো পণ্য পাওয়া যায়নি।</p>
                        <button
                          onClick={() => {
                            setFilterCategory('');
                            setFilterInStockOnly(false);
                            setFilterSort('default');
                          }}
                          className="text-xs text-emerald-700 font-bold hover:underline"
                        >
                          ফিল্টার রিসেট করুন
                        </button>
                      </div>
                    ) : (
                      <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 gap-3 sm:gap-4">
                        {filteredShopProducts.map(p => (
                          <ProductCard
                            key={p.id}
                            product={p}
                            onSelect={() => goToProduct(p.slug)}
                            onOrder={() => handleOpenQuickOrder(p, 0, 1)}
                          />
                        ))}
                      </div>
                    )}
                  </div>
                </div>
              </div>
            )}

            {/* 3. CATEGORY SPECIFIC VIEW */}
            {currentView === 'category' && (
              <div className="p-4 space-y-4">
                <div className="text-xs text-slate-500 flex items-center gap-1.5">
                  <span onClick={() => setCurrentView('home')} className="hover:text-emerald-700 cursor-pointer">হোম</span>
                  <span>/</span>
                  <span onClick={() => setCurrentView('shop')} className="hover:text-emerald-700 cursor-pointer">শপ</span>
                  <span>/</span>
                  <span className="font-bold text-slate-800">
                    {CATEGORIES_DATA.find(c => c.slug === activeCategorySlug)?.bangla || 'ক্যাটাগরি'}
                  </span>
                </div>

                <div className="bg-emerald-900 text-white rounded-xl p-5">
                  <h1 className="text-lg sm:text-xl font-bold">
                    {CATEGORIES_DATA.find(c => c.slug === activeCategorySlug)?.bangla}
                  </h1>
                  <p className="text-xs text-emerald-100 mt-1">
                    নাফরোর ১০০% খাঁটি ও পরীক্ষিত পণ্যের সমাহার
                  </p>
                </div>

                <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                  {STOREFRONT_PRODUCTS.filter(p => p.categorySlug === activeCategorySlug).map(p => (
                    <ProductCard
                      key={p.id}
                      product={p}
                      onSelect={() => goToProduct(p.slug)}
                      onOrder={() => handleOpenQuickOrder(p, 0, 1)}
                    />
                  ))}
                </div>
              </div>
            )}

            {/* 4. PRODUCT DETAIL VIEW */}
            {currentView === 'product' && activeProduct && (
              <div className="p-4 space-y-6">
                {/* Breadcrumbs */}
                <div className="text-xs text-slate-500 flex items-center gap-1.5 flex-wrap">
                  <span onClick={() => setCurrentView('home')} className="hover:text-emerald-700 cursor-pointer">হোম</span>
                  <span>/</span>
                  <span onClick={() => goToCategory(activeProduct.categorySlug)} className="hover:text-emerald-700 cursor-pointer">
                    {activeProduct.category}
                  </span>
                  <span>/</span>
                  <span className="font-bold text-slate-800 truncate">{activeProduct.name}</span>
                </div>

                <div className="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                  <div className="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    {/* Image Gallery */}
                    <div className="space-y-3">
                      <div className="aspect-square bg-slate-100 rounded-xl overflow-hidden border border-slate-200 relative">
                        <img
                          src={activeProduct.images[selectedImageIdx] || activeProduct.images[0]}
                          alt={activeProduct.name}
                          className="w-full h-full object-cover"
                        />
                      </div>
                      {activeProduct.images.length > 1 && (
                        <div className="flex gap-2 overflow-x-auto">
                          {activeProduct.images.map((img, idx) => (
                            <button
                              key={idx}
                              onClick={() => setSelectedImageIdx(idx)}
                              className={`w-14 h-14 rounded-lg overflow-hidden border-2 flex-shrink-0 ${selectedImageIdx === idx ? 'border-emerald-600' : 'border-slate-200'}`}
                            >
                              <img src={img} alt="Thumb" className="w-full h-full object-cover" />
                            </button>
                          ))}
                        </div>
                      )}
                    </div>

                    {/* Product Meta & Controls */}
                    <div className="space-y-4">
                      <div>
                        <div className="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-1">
                          {activeProduct.brand}
                        </div>
                        <h1 className="text-lg sm:text-2xl font-black text-slate-900 leading-snug">
                          {activeProduct.name}
                        </h1>
                        <div className="text-xs text-slate-500 mt-1 font-mono">
                          SKU: {activeProduct.variants[selectedVariantIdx]?.sku || activeProduct.sku}
                        </div>
                      </div>

                      {/* Pricing */}
                      <div className="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl flex items-baseline gap-3">
                        <span className="text-2xl font-black text-emerald-800">
                          ৳{activeProduct.variants[selectedVariantIdx] 
                            ? (activeProduct.variants[selectedVariantIdx].discount_price ?? activeProduct.variants[selectedVariantIdx].price)
                            : (activeProduct.discount_price ?? activeProduct.regular_price)}
                        </span>
                        {(activeProduct.variants[selectedVariantIdx]?.price || activeProduct.regular_price) > 
                          (activeProduct.variants[selectedVariantIdx] 
                            ? (activeProduct.variants[selectedVariantIdx].discount_price ?? activeProduct.variants[selectedVariantIdx].price)
                            : (activeProduct.discount_price ?? activeProduct.regular_price)) && (
                          <span className="text-sm text-slate-400 line-through">
                            ৳{activeProduct.variants[selectedVariantIdx]?.price ?? activeProduct.regular_price}
                          </span>
                        )}
                        <span className="ml-auto text-xs font-semibold text-emerald-800 bg-emerald-100 px-2 py-0.5 rounded">
                          ক্যাশ অন ডেলিভারি
                        </span>
                      </div>

                      {/* Variant Selection */}
                      {activeProduct.variants.length > 0 && (
                        <div>
                          <label className="text-xs font-bold text-slate-800 block mb-2">
                            প্যাকেজিং / সাইজ নির্বাচন করুন:
                          </label>
                          <div className="flex flex-wrap gap-2">
                            {activeProduct.variants.map((v, idx) => (
                              <button
                                key={idx}
                                onClick={() => setSelectedVariantIdx(idx)}
                                className={`px-3 py-2 rounded-xl text-xs font-bold border transition-all ${
                                  selectedVariantIdx === idx
                                    ? 'bg-emerald-700 text-white border-emerald-700 shadow-md'
                                    : 'bg-white text-slate-700 border-slate-300 hover:border-emerald-600'
                                }`}
                              >
                                {v.title} — ৳{v.discount_price ?? v.price}
                              </button>
                            ))}
                          </div>
                        </div>
                      )}

                      {/* Short Description */}
                      <p className="text-xs text-slate-600 leading-relaxed">
                        {activeProduct.short_description}
                      </p>

                      {/* Quantity Stepper */}
                      <div className="flex items-center gap-3 py-2">
                        <span className="text-xs font-bold text-slate-800">পরিমাণ:</span>
                        <div className="flex items-center border border-slate-300 rounded-lg overflow-hidden bg-slate-50">
                          <button
                            type="button"
                            onClick={() => setDetailQty(Math.max(1, detailQty - 1))}
                            className="px-2.5 py-1 text-slate-700 hover:bg-slate-200 font-bold"
                          >
                            <Minus className="w-3.5 h-3.5" />
                          </button>
                          <span className="px-3 text-xs font-bold text-slate-900 min-w-[28px] text-center">
                            {detailQty}
                          </span>
                          <button
                            type="button"
                            onClick={() => setDetailQty(detailQty + 1)}
                            className="px-2.5 py-1 text-slate-700 hover:bg-slate-200 font-bold"
                          >
                            <Plus className="w-3.5 h-3.5" />
                          </button>
                        </div>
                      </div>

                      {/* Action Buttons */}
                      <div className="space-y-2 pt-1">
                        <button
                          onClick={() => handleOpenQuickOrder(activeProduct, selectedVariantIdx, detailQty)}
                          className="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-black text-sm py-3 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2"
                        >
                          <Sparkles className="w-4 h-4 text-amber-300" />
                          <span>সরাসরি অর্ডার করুন (Quick Checkout)</span>
                        </button>

                        <button
                          onClick={() => handleAddToCart(activeProduct, selectedVariantIdx, detailQty)}
                          className="w-full bg-white border-2 border-emerald-700 text-emerald-800 font-black text-xs py-2.5 rounded-xl hover:bg-emerald-50 transition-colors flex items-center justify-center gap-2"
                        >
                          <ShoppingBag className="w-4 h-4" />
                          <span>কার্টে যোগ করুন</span>
                        </button>
                      </div>

                      {/* WhatsApp Direct Order */}
                      <div className="pt-2">
                        <a
                          href={`https://wa.me/8801553777879?text=${encodeURIComponent(`আসসালামু আলাইকুম, আমি নাফরো থেকে "${activeProduct.name}" অর্ডার করতে চাই।`)}`}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="w-full bg-green-600 hover:bg-green-700 text-white font-bold text-xs py-2.5 rounded-xl flex items-center justify-center gap-2 transition-colors"
                        >
                          <MessageCircle className="w-4 h-4" />
                          <span>হোয়াটসঅ্যাপে অর্ডার করুন (01553-777879)</span>
                        </a>
                      </div>
                    </div>
                  </div>

                  {/* Full Description & Purity Details */}
                  <div className="mt-8 pt-6 border-t border-slate-200 space-y-4">
                    <h3 className="text-sm font-bold text-slate-900 uppercase tracking-wider">
                      পণ্যের বিস্তারিত বিবরণ ও উপকারিতা
                    </h3>
                    <p className="text-xs text-slate-700 leading-relaxed whitespace-pre-line">
                      {activeProduct.full_description}
                    </p>
                  </div>
                </div>
              </div>
            )}

            {/* 5. SEARCH RESULTS VIEW */}
            {currentView === 'search' && (
              <div className="p-4 space-y-4">
                <div className="text-xs text-slate-500 flex items-center gap-1.5">
                  <span onClick={() => setCurrentView('home')} className="hover:text-emerald-700 cursor-pointer">হোম</span>
                  <span>/</span>
                  <span className="font-bold text-slate-800">অনুসন্ধান ফলাফল: "{searchSubmittedQuery}"</span>
                </div>

                <div className="bg-white border border-slate-200 rounded-xl p-4">
                  <h1 className="text-sm font-bold text-slate-800 mb-1">
                    "{searchSubmittedQuery}" এর ফলাফল ({searchResults.length} টি পণ্য পাওয়া গেছে)
                  </h1>
                </div>

                {searchResults.length === 0 ? (
                  <div className="p-12 text-center bg-white border border-slate-200 rounded-xl">
                    <p className="text-slate-500 text-sm mb-4">
                      দুঃখিত, "{searchSubmittedQuery}" সম্পর্কিত কোনো পণ্য খুঁজে পাওয়া যায়নি।
                    </p>
                    <button
                      onClick={() => setCurrentView('shop')}
                      className="bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-lg"
                    >
                      সকল ক্যাটালগ ব্রাউজ করুন &rarr;
                    </button>
                  </div>
                ) : (
                  <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
                    {searchResults.map(p => (
                      <ProductCard
                        key={p.id}
                        product={p}
                        onSelect={() => goToProduct(p.slug)}
                        onOrder={() => handleOpenQuickOrder(p, 0, 1)}
                      />
                    ))}
                  </div>
                )}
              </div>
            )}

            {/* 6. CART VIEW */}
            {currentView === 'cart' && (
              <CartView
                items={cartItems}
                onUpdateQty={handleUpdateCartQty}
                onRemoveItem={handleRemoveFromCart}
                onClearCart={handleClearCart}
                onProceedToCheckout={() => {
                  setCurrentView('checkout');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
                onContinueShopping={() => {
                  setCurrentView('shop');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              />
            )}

            {/* 7. CHECKOUT VIEW */}
            {currentView === 'checkout' && (
              <CheckoutView
                items={cartItems}
                onPlaceOrder={handleOrderPlaced}
                onBackToCart={() => {
                  setCurrentView('cart');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              />
            )}

            {/* 8. ORDER SUCCESS VIEW */}
            {currentView === 'order-success' && currentOrder && (
              <OrderSuccessView
                order={currentOrder}
                onContinueShopping={() => {
                  setCurrentView('shop');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
                onReturnHome={() => {
                  setCurrentView('home');
                  window.scrollTo({ top: 0, behavior: 'smooth' });
                }}
              />
            )}

          </div>

          {/* MOBILE BOTTOM NAVIGATION BAR */}
          <MobileBottomNav
            currentPath={currentView === 'home' ? '/' : `/${currentView}`}
            onNavigate={(path) => {
              if (path === '/') setCurrentView('home');
              else if (path === '/shop') setCurrentView('shop');
              else if (path === '/categories') setCurrentView('shop');
              else if (path === '/search') setCurrentView('search');
              else if (path === '/cart') setCurrentView('cart');
              window.scrollTo({ top: 0, behavior: 'smooth' });
            }}
            cartCount={cartItems.reduce((acc, it) => acc + it.quantity, 0)}
          />

          {/* GLOBAL FOOTER */}
          <footer className="bg-slate-950 text-slate-300 border-t border-slate-800 mt-12 pb-16 sm:pb-0">
            <div className="p-6 sm:p-8 max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 text-xs">
              <div className="space-y-3">
                <div className="flex items-center gap-2">
                  <div className="w-8 h-8 rounded-lg bg-emerald-700 text-white font-bold flex items-center justify-center text-sm">
                    N
                  </div>
                  <div>
                    <span className="text-base font-black text-white">NAFRO BD</span>
                    <span className="block text-[10px] text-amber-400 font-semibold">Always Pure (nafrobd.com)</span>
                  </div>
                </div>
                <p className="text-slate-400 text-[11px] leading-relaxed">
                  নাফরো (Nafro) শতভাগ বিশুদ্ধ খাদ্যপণ্য, প্রাকৃতিক ভেষজ এবং ঐতিহ্যবাহী হস্তশিল্পের বিশ্বস্ত বাংলাদেশি ই-কমার্স প্রতিষ্ঠান।
                </p>
                <div className="text-[11px] space-y-1 text-slate-400">
                  <div>📞 হটলাইন: <strong className="text-emerald-400">+88 01553 777879</strong></div>
                  <div>💬 WhatsApp: <strong className="text-emerald-400">+8801553777879</strong></div>
                  <div>✉️ ইমেইল: <span className="text-slate-300">info.nafrobd@gmail.com</span></div>
                  <div>🌐 ওয়েবসাইট: <span className="text-slate-300">https://nafrobd.com</span></div>
                  <div>📍 ঠিকানা: ঢাকা, বাংলাদেশ (সারাদেশে হোম ডেলিভারি)</div>
                </div>
              </div>

              <div>
                <div className="font-bold text-white text-xs mb-2">জনপ্রিয় ক্যাটাগরি</div>
                <div className="space-y-1.5 text-slate-400">
                  <div onClick={() => goToCategory('pure-ghee')} className="hover:text-emerald-400 cursor-pointer">নাফরো খাঁটি গাওয়া ঘি</div>
                  <div onClick={() => goToCategory('mustard-oil')} className="hover:text-emerald-400 cursor-pointer">ঘানিভাঙ্গা সরিষার তেল</div>
                  <div onClick={() => goToCategory('date-jaggery')} className="hover:text-emerald-400 cursor-pointer">খেজুরের ঝোলা ও পাটালি গুড়</div>
                  <div onClick={() => goToCategory('hair-oil')} className="hover:text-emerald-400 cursor-pointer">আয়েশা হারবাল হেয়ার অয়েল</div>
                  <div onClick={() => goToCategory('traditional-shawls')} className="hover:text-emerald-400 cursor-pointer">হস্তশিল্পের উলেন ক্রুশেট শাল</div>
                  <div onClick={() => goToCategory('natural-honey')} className="hover:text-emerald-400 cursor-pointer">সুন্দরবনের প্রাকৃতিক মধু</div>
                </div>
              </div>

              <div>
                <div className="font-bold text-white text-xs mb-2">গ্রাহক সেবা ও পলিসি</div>
                <div className="space-y-1.5 text-slate-400">
                  <div onClick={() => setCurrentView('shop')} className="hover:text-emerald-400 cursor-pointer">সকল পণ্য তালিকা</div>
                  <div>ডেলিভারি চার্জ: ঢাকা ৬০ ৳ / দেশ ১২০ ৳</div>
                  <div>রিটার্ন ও রিপ্লেসমেন্ট গ্যারান্টি</div>
                  <div className="text-emerald-400 font-semibold">সরাসরি ক্যাশ অন ডেলিভারি</div>
                </div>
              </div>

              <div>
                <div className="font-bold text-white text-xs mb-2">পেমেন্ট মেথড ও নিশ্চয়তা</div>
                <p className="text-[11px] text-slate-400 mb-2">ক্যাশ অন ডেলিভারি ছাড়াও বিকাশ, নগদ ও কার্ড পেমেন্ট সমর্থিত।</p>
                <div className="flex flex-wrap gap-1 text-[10px]">
                  <span className="bg-slate-800 text-slate-200 px-2 py-0.5 rounded border border-slate-700">Cash on Delivery</span>
                  <span className="bg-slate-800 text-slate-200 px-2 py-0.5 rounded border border-slate-700">bKash</span>
                  <span className="bg-slate-800 text-slate-200 px-2 py-0.5 rounded border border-slate-700">Nagad</span>
                  <span className="bg-slate-800 text-slate-200 px-2 py-0.5 rounded border border-slate-700">Cards</span>
                </div>
              </div>
            </div>

            <div className="border-t border-slate-800 py-3 px-6 text-center text-[11px] text-slate-500">
              &copy; {new Date().getFullYear()} Nafro BD (nafrobd.com) — Always Pure. সর্বস্বত্ব সংরক্ষিত।
            </div>
          </footer>

          {/* REAL 1-CLICK QUICK ORDER MODAL */}
          {quickOrderState.open && quickOrderState.product && (
            <QuickOrderModal
              product={quickOrderState.product}
              variantIdx={quickOrderState.variantIdx}
              initialQty={quickOrderState.qty}
              isOpen={quickOrderState.open}
              onClose={() => setQuickOrderState(prev => ({ ...prev, open: false }))}
              onOrderPlaced={handleOrderPlaced}
            />
          )}

          {/* ADD TO CART TOAST NOTIFICATION */}
          {toastMessage.show && (
            <div className="fixed bottom-6 right-6 z-50 bg-white border-2 border-emerald-400 rounded-2xl p-4 shadow-2xl max-w-xs animate-bounce">
              <div className="flex items-center gap-2 text-emerald-800 font-bold text-xs mb-1">
                <CheckCircle2 className="w-4 h-4 text-emerald-600" />
                <span>কার্টে যোগ হয়েছে!</span>
              </div>
              <div className="text-[11px] text-slate-600 line-clamp-1 mb-2.5">
                {toastMessage.name} কার্টে যুক্ত হয়েছে।
              </div>
              <div className="flex items-center gap-2">
                <button
                  onClick={() => {
                    setToastMessage({ show: false, name: '' });
                    setCurrentView('cart');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                  }}
                  className="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs py-1.5 px-2.5 rounded-lg text-center"
                >
                  কার্ট দেখুন
                </button>
                <button
                  onClick={() => setToastMessage({ show: false, name: '' })}
                  className="bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-semibold py-1.5 px-2 rounded-lg"
                >
                  চালিয়ে যান
                </button>
              </div>
            </div>
          )}

        </div>
      </div>
    </div>
  );
}

// Reusable Product Card Component
function ProductCard({ 
  product, 
  onSelect, 
  onOrder 
}: { 
  product: StorefrontProduct; 
  onSelect: () => void; 
  onOrder: () => void; 
}) {
  const hasDiscount = Boolean(product.discount_price && product.discount_price < product.regular_price);
  const currentPrice = hasDiscount ? product.discount_price! : product.regular_price;
  const discountPercent = hasDiscount ? Math.round(((product.regular_price - currentPrice) / product.regular_price) * 100) : 0;

  return (
    <div className="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-emerald-500 hover:shadow-lg transition-all duration-200 flex flex-col group">
      <div 
        onClick={onSelect}
        className="aspect-square bg-slate-100 relative overflow-hidden cursor-pointer"
      >
        <img
          src={product.images[0]}
          alt={product.name}
          className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
          loading="lazy"
        />

        {/* Badges */}
        <div className="absolute top-2 left-2 flex flex-col gap-1">
          {hasDiscount && (
            <span className="bg-red-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded shadow">
              {discountPercent}% ছাড়
            </span>
          )}
          {product.is_best_seller && (
            <span className="bg-emerald-700 text-white text-[10px] font-bold px-1.5 py-0.5 rounded shadow">
              সেরা বিক্রিত
            </span>
          )}
        </div>
      </div>

      <div className="p-3 flex-1 flex flex-col justify-between">
        <div>
          <div className="text-[10px] text-slate-400 font-medium uppercase tracking-wider">{product.brand}</div>
          <h3 
            onClick={onSelect}
            className="text-xs font-bold text-slate-800 line-clamp-2 mt-0.5 hover:text-emerald-700 cursor-pointer"
          >
            {product.name}
          </h3>
        </div>

        <div className="mt-2 pt-2 border-t border-slate-100">
          <div className="flex items-baseline gap-1.5 mb-2">
            <span className="text-sm sm:text-base font-extrabold text-emerald-800">
              ৳{currentPrice}
            </span>
            {hasDiscount && (
              <span className="text-[11px] text-slate-400 line-through">
                ৳{product.regular_price}
              </span>
            )}
          </div>

          <div className="flex gap-1.5">
            <button
              onClick={onOrder}
              className="flex-[1.2] bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[11px] py-1.5 rounded-lg transition-colors flex items-center justify-center gap-1 shadow-sm"
              title="১-ক্লিক সরাসরি অর্ডার"
            >
              <Sparkles className="w-3 h-3 text-amber-300" />
              <span>অর্ডার করুন</span>
            </button>

            <button
              onClick={onSelect}
              className="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] py-1.5 rounded-lg border border-slate-200 transition-colors flex items-center justify-center gap-1"
            >
              <span>বিস্তারিত</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
