/**
 * Phase 3: Product + Category + Brand Management Interactive Inspector
 * Shuddho Pure Bangladeshi Food E-Commerce Platform (PHP 8.2 & MySQL on Hostinger)
 */

import React, { useState } from 'react';
import { CustomerStorefront } from './components/CustomerStorefront';
import { 
  Database, 
  ShieldCheck, 
  Server, 
  FolderTree, 
  FileText, 
  CheckCircle2, 
  Lock, 
  Code2, 
  Package, 
  Cpu, 
  Boxes, 
  Sparkles, 
  LogOut, 
  UserCheck, 
  Users, 
  ShoppingBag, 
  Layers, 
  Clock, 
  TrendingUp, 
  AlertTriangle, 
  ArrowRight,
  Eye,
  KeyRound,
  ShieldAlert,
  ChevronRight,
  Menu,
  X,
  Search,
  Filter,
  Plus,
  Image as ImageIcon,
  Tag,
  DollarSign,
  Trash2,
  Edit,
  ExternalLink,
  Sliders,
  Check,
  Percent,
  Globe,
  Share2,
  Smartphone,
  Monitor
} from 'lucide-react';

interface TableDefinition {
  name: string;
  category: string;
  description: string;
  columns: { name: string; type: string; key?: string; extra?: string }[];
  indexes: string[];
}

const SCHEMA_TABLES: TableDefinition[] = [
  {
    name: 'products',
    category: 'Catalog Core',
    description: 'Master catalog for mustard oil, honey, ghee, spices, dates with pricing, stock & SEO.',
    columns: [
      { name: 'id', type: 'INT UNSIGNED', key: 'PK', extra: 'AUTO_INCREMENT' },
      { name: 'category_id', type: 'INT UNSIGNED NULL', key: 'FK' },
      { name: 'brand_id', type: 'INT UNSIGNED NULL', key: 'FK' },
      { name: 'name', type: 'VARCHAR(255)' },
      { name: 'slug', type: 'VARCHAR(255)', key: 'UNIQUE' },
      { name: 'sku', type: 'VARCHAR(100)', key: 'UNIQUE' },
      { name: 'short_description', type: 'TEXT NULL' },
      { name: 'full_description', type: 'LONGTEXT NULL' },
      { name: 'regular_price', type: 'DECIMAL(10,2)', extra: 'DEFAULT 0.00' },
      { name: 'discount_price', type: 'DECIMAL(10,2) NULL' },
      { name: 'stock_quantity', type: 'INT', extra: 'DEFAULT 0' },
      { name: 'stock_status', type: "ENUM('in_stock', 'out_of_stock', 'backorder')", extra: "DEFAULT 'in_stock'" },
      { name: 'weight', type: 'VARCHAR(50) NULL' },
      { name: 'unit', type: 'VARCHAR(50)', extra: "DEFAULT 'kg'" },
      { name: 'status', type: "ENUM('active', 'inactive', 'draft')", extra: "DEFAULT 'active'" },
      { name: 'low_stock_threshold', type: 'INT', extra: 'DEFAULT 5' },
      { name: 'is_featured', type: 'TINYINT(1)', extra: 'DEFAULT 0' },
      { name: 'is_best_seller', type: 'TINYINT(1)', extra: 'DEFAULT 0' },
      { name: 'is_new', type: 'TINYINT(1)', extra: 'DEFAULT 1' },
      { name: 'tags', type: 'VARCHAR(255) NULL' },
      { name: 'seo_title', type: 'VARCHAR(255) NULL' },
      { name: 'seo_description', type: 'TEXT NULL' },
      { name: 'created_at', type: 'TIMESTAMP', extra: 'CURRENT_TIMESTAMP' },
      { name: 'updated_at', type: 'TIMESTAMP', extra: 'ON UPDATE CURRENT_TIMESTAMP' },
    ],
    indexes: ['PRIMARY KEY (id)', 'UNIQUE uk_product_slug (slug)', 'UNIQUE uk_product_sku (sku)', 'KEY idx_product_category (category_id)', 'KEY idx_product_brand (brand_id)']
  },
  {
    name: 'product_variants',
    category: 'Catalog Variations',
    description: 'Packaging sizes (e.g. 500ml, 1 Liter, 2 Liter, 5 Liter, 250g, 500g, 1kg) with individual prices and stock.',
    columns: [
      { name: 'id', type: 'INT UNSIGNED', key: 'PK', extra: 'AUTO_INCREMENT' },
      { name: 'product_id', type: 'INT UNSIGNED', key: 'FK' },
      { name: 'title', type: 'VARCHAR(100)' },
      { name: 'sku', type: 'VARCHAR(100) NULL', key: 'UNIQUE' },
      { name: 'price', type: 'DECIMAL(10,2)', extra: 'DEFAULT 0.00' },
      { name: 'discount_price', type: 'DECIMAL(10,2) NULL' },
      { name: 'stock_quantity', type: 'INT', extra: 'DEFAULT 0' },
      { name: 'weight', type: 'VARCHAR(50) NULL' },
      { name: 'unit', type: 'VARCHAR(50)', extra: "DEFAULT 'kg'" },
      { name: 'is_active', type: 'TINYINT(1)', extra: 'DEFAULT 1' },
      { name: 'sort_order', type: 'INT', extra: 'DEFAULT 0' },
    ],
    indexes: ['PRIMARY KEY (id)', 'KEY idx_variant_product (product_id)', 'UNIQUE uk_variant_sku (sku)']
  },
  {
    name: 'product_images',
    category: 'Media & Gallery',
    description: 'Product photo gallery and primary thumbnail pointer with alt text.',
    columns: [
      { name: 'id', type: 'INT UNSIGNED', key: 'PK', extra: 'AUTO_INCREMENT' },
      { name: 'product_id', type: 'INT UNSIGNED', key: 'FK' },
      { name: 'image_path', type: 'VARCHAR(255)' },
      { name: 'alt_text', type: 'VARCHAR(255) NULL' },
      { name: 'is_thumbnail', type: 'TINYINT(1)', extra: 'DEFAULT 0' },
      { name: 'sort_order', type: 'INT', extra: 'DEFAULT 0' },
      { name: 'created_at', type: 'TIMESTAMP', extra: 'CURRENT_TIMESTAMP' },
    ],
    indexes: ['PRIMARY KEY (id)', 'KEY idx_image_product (product_id)', 'KEY idx_image_thumbnail (is_thumbnail)']
  },
  {
    name: 'categories',
    category: 'Catalog Structure',
    description: 'Pure food categories (Mustard Oil, Natural Honey, Pure Ghee, Organic Spices, etc.).',
    columns: [
      { name: 'id', type: 'INT UNSIGNED', key: 'PK', extra: 'AUTO_INCREMENT' },
      { name: 'parent_id', type: 'INT UNSIGNED NULL', key: 'FK' },
      { name: 'name', type: 'VARCHAR(150)' },
      { name: 'slug', type: 'VARCHAR(180)', key: 'UNIQUE' },
      { name: 'description', type: 'TEXT NULL' },
      { name: 'image', type: 'VARCHAR(255) NULL' },
      { name: 'icon', type: 'VARCHAR(100) NULL' },
      { name: 'sort_order', type: 'INT', extra: 'DEFAULT 0' },
      { name: 'is_active', type: 'TINYINT(1)', extra: 'DEFAULT 1' },
      { name: 'meta_title', type: 'VARCHAR(255) NULL' },
      { name: 'meta_description', type: 'TEXT NULL' },
      { name: 'created_at', type: 'TIMESTAMP' }
    ],
    indexes: ['PRIMARY KEY (id)', 'UNIQUE uk_category_slug (slug)', 'KEY idx_category_parent (parent_id)']
  },
  {
    name: 'brands',
    category: 'Catalog Structure',
    description: 'Producers & trusted manufacturer brands (Shuddho Farm Fresh, Sundarban Natural, etc.).',
    columns: [
      { name: 'id', type: 'INT UNSIGNED', key: 'PK', extra: 'AUTO_INCREMENT' },
      { name: 'name', type: 'VARCHAR(150)' },
      { name: 'slug', type: 'VARCHAR(180)', key: 'UNIQUE' },
      { name: 'logo', type: 'VARCHAR(255) NULL' },
      { name: 'description', type: 'TEXT NULL' },
      { name: 'website', type: 'VARCHAR(255) NULL' },
      { name: 'sort_order', type: 'INT', extra: 'DEFAULT 0' },
      { name: 'is_active', type: 'TINYINT(1)', extra: 'DEFAULT 1' },
    ],
    indexes: ['PRIMARY KEY (id)', 'UNIQUE uk_brand_slug (slug)']
  }
];

interface ProductItem {
  id: number;
  name: string;
  slug: string;
  sku: string;
  category: string;
  brand: string;
  regular_price: number;
  discount_price: number | null;
  stock_quantity: number;
  stock_status: 'in_stock' | 'out_of_stock' | 'backorder';
  status: 'active' | 'draft' | 'inactive';
  low_stock_threshold: number;
  is_featured: boolean;
  is_best_seller: boolean;
  unit: string;
  variants: { title: string; price: number; stock: number }[];
  images_count: number;
}

const INITIAL_PRODUCTS: ProductItem[] = [
  {
    id: 1,
    name: 'Nafro 100% Pure Khati Gaowa Ghee (নাফরো খাঁটি গাওয়া ঘি)',
    slug: 'nafro-khati-gaowa-ghee',
    sku: 'NAF-GHE-001',
    category: 'Pure Ghee (খাঁটি গাওয়া ঘি)',
    brand: 'Nafro - Always Pure',
    regular_price: 1650,
    discount_price: 1550,
    stock_quantity: 35,
    stock_status: 'in_stock',
    status: 'active',
    low_stock_threshold: 5,
    is_featured: true,
    is_best_seller: true,
    unit: 'kg',
    variants: [
      { title: '250 gm Glass Jar', price: 395, stock: 15 },
      { title: '500 gm Glass Jar', price: 780, stock: 12 },
      { title: '1 kg Family Pack', price: 1550, stock: 8 }
    ],
    images_count: 2
  },
  {
    id: 2,
    name: 'Nafro Ghani Cold-Pressed Mustard Oil (নাফরো ঘানিভাঙ্গা সরিষার তেল)',
    slug: 'nafro-ghani-mustard-oil',
    sku: 'NAF-OIL-001',
    category: 'Mustard Oil (সরিষার তেল)',
    brand: 'Nafro - Always Pure',
    regular_price: 450,
    discount_price: 420,
    stock_quantity: 50,
    stock_status: 'in_stock',
    status: 'active',
    low_stock_threshold: 10,
    is_featured: true,
    is_best_seller: true,
    unit: 'liter',
    variants: [
      { title: '500 ml Bottle', price: 215, stock: 20 },
      { title: '1 Liter Bottle', price: 420, stock: 18 },
      { title: '2 Liter Jar', price: 820, stock: 8 },
      { title: '5 Liter Canister', price: 2000, stock: 4 }
    ],
    images_count: 2
  },
  {
    id: 3,
    name: 'Nafro Authentic Khejur Jhola Gur (যশোরের খাঁটি খেজুরের ঝোলা গুড়)',
    slug: 'nafro-khejur-jhola-gur',
    sku: 'NAF-GUR-001',
    category: 'Date Jaggery (খেজুরের গুড়)',
    brand: 'Nafro - Always Pure',
    regular_price: 320,
    discount_price: 290,
    stock_quantity: 40,
    stock_status: 'in_stock',
    status: 'active',
    low_stock_threshold: 8,
    is_featured: true,
    is_best_seller: true,
    unit: 'kg',
    variants: [
      { title: '500 gm Glass Jar', price: 150, stock: 20 },
      { title: '1 kg Food Grade Jar', price: 290, stock: 20 }
    ],
    images_count: 2
  },
  {
    id: 4,
    name: 'Ayesha 100% Natural Herbal Hair Oil (আয়েশা হারবাল হেয়ার অয়েল)',
    slug: 'ayesha-natural-herbal-hair-oil',
    sku: 'NAF-AYE-001',
    category: 'Ayesha Hair Oil (হারবাল হেয়ার অয়েল)',
    brand: 'Ayesha Herbal by Nafro',
    regular_price: 520,
    discount_price: 480,
    stock_quantity: 25,
    stock_status: 'in_stock',
    status: 'active',
    low_stock_threshold: 5,
    is_featured: true,
    is_best_seller: true,
    unit: 'bottle',
    variants: [
      { title: '100 ml Bottle', price: 250, stock: 15 },
      { title: '200 ml Value Pack', price: 480, stock: 10 }
    ],
    images_count: 1
  },
  {
    id: 5,
    name: 'Nafro Sundarban Wild Raw Honey (সুন্দরবনের প্রাকৃতিক মধু)',
    slug: 'nafro-sundarban-wild-honey',
    sku: 'NAF-HNY-001',
    category: 'Natural Honey (প্রাকৃতিক মধু)',
    brand: 'Nafro - Always Pure',
    regular_price: 950,
    discount_price: 880,
    stock_quantity: 28,
    stock_status: 'in_stock',
    status: 'active',
    low_stock_threshold: 5,
    is_featured: true,
    is_best_seller: false,
    unit: 'kg',
    variants: [
      { title: '250 gm Glass Jar', price: 245, stock: 12 },
      { title: '500 gm Glass Jar', price: 460, stock: 10 },
      { title: '1 kg Family Jar', price: 880, stock: 6 }
    ],
    images_count: 2
  },
  {
    id: 6,
    name: 'Nafro Hand-Woven Woolen Crocheted Shawl (হস্তশিল্পের উলেন ক্রুশেট শাল)',
    slug: 'nafro-hand-woven-woolen-shawl',
    sku: 'NAF-SHW-001',
    category: 'Traditional Shawls (হস্তশিল্পের শাল)',
    brand: 'Nafro Crafts',
    regular_price: 1450,
    discount_price: 1250,
    stock_quantity: 15,
    stock_status: 'in_stock',
    status: 'active',
    low_stock_threshold: 3,
    is_featured: true,
    is_best_seller: true,
    unit: 'piece',
    variants: [
      { title: 'Classic Beige Crocheted', price: 1250, stock: 8 },
      { title: 'Royal Maroon Woolen', price: 1250, stock: 7 }
    ],
    images_count: 2
  }
];

export default function App() {
  const [activeTab, setActiveTab] = useState<'storefront' | 'admin_demo' | 'seo_suite' | 'catalog' | 'schema' | 'architecture' | 'deployment'>('storefront');
  const [adminSection, setAdminSection] = useState<'dashboard' | 'products' | 'categories' | 'brands' | 'seo'>('products');
  const [isAdminLoggedIn, setIsAdminLoggedIn] = useState(true);
  const [selectedTable, setSelectedTable] = useState('products');

  // SEO Configuration State
  const [seoSettings, setSeoSettings] = useState({
    site_name: 'Nafro BD',
    site_title: 'Nafro BD | Always Pure - 100% Pure Food, Date Jaggery, Herbal Hair Oil & Traditional Shawls',
    site_description: 'Order pure cow ghee, cold-pressed mustard oil, date jaggery, Ayesha herbal hair oil & hand-woven crocheted shawls online in Bangladesh from Nafro BD.',
    default_keywords: 'nafro, nafro bd, nafro always pure, khati ghee, mustard oil, khejur gur, ayesha hair oil, woolen shawl, katan saree, bangladesh',
    canonical_base_url: 'https://nafrobd.com',
    default_robots_policy: 'index, follow',
    google_search_console_code: 'google-site-verification=nafro_gsc_auth_token_2026',
    google_analytics_id: 'G-NAFROBD2026',
    facebook_pixel_id: '987654321012345',
    organization_name: 'Nafro BD (Always Pure)',
    support_phone: '01553-777879',
    support_email: 'info.nafrobd@gmail.com',
    company_address: 'Dhaka, Bangladesh (Home Delivery Across 64 Districts)',
    facebook_page_url: 'https://facebook.com/nafrobd',
    instagram_url: 'https://instagram.com/nafrobd',
    youtube_url: 'https://youtube.com/@nafrobd',
    default_og_image: '/uploads/seo/nafro_og_social.jpg'
  });
  const [seoSavedNotice, setSeoSavedNotice] = useState(false);
  const [serpDevice, setSerpDevice] = useState<'desktop' | 'mobile'>('desktop');
  const [activeSchemaType, setActiveSchemaType] = useState<'product' | 'organization' | 'breadcrumbs' | 'website' | 'category'>('product');
  const [selectedSeoProduct, setSelectedSeoProduct] = useState<ProductItem>(INITIAL_PRODUCTS[0]);
  const [robotsTestUrl, setRobotsTestUrl] = useState('/product/nafro-khati-gaowa-ghee');
  const [sitemapFilter, setSitemapFilter] = useState<'all' | 'products' | 'categories' | 'brands'>('all');
  const [seoSuiteTab, setSeoSuiteTab] = useState<'serp' | 'schemas' | 'sitemap' | 'robots' | 'social' | 'canonical'>('serp');
  const [canonicalInputUrl, setCanonicalInputUrl] = useState('https://nafrobd.com/product/nafro-khati-gaowa-ghee?utm_source=facebook&fbclid=xyz123');
  
  // Catalog simulation state
  const [products, setProducts] = useState<ProductItem[]>(INITIAL_PRODUCTS);
  const [searchTerm, setSearchTerm] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('');
  const [stockFilter, setStockFilter] = useState('');
  const [showAddProductModal, setShowAddProductModal] = useState(false);
  const [selectedProductVariants, setSelectedProductVariants] = useState<ProductItem | null>(null);

  // New product form state
  const [newProduct, setNewProduct] = useState({
    name: '',
    category: 'Pure Ghee (খাঁটি গাওয়া ঘি)',
    brand: 'Nafro - Always Pure',
    price: 820,
    stock: 20,
    unit: 'kg',
    hasVariants: false,
    variants: [{ title: '500 gm', price: 780, stock: 10 }, { title: '1 kg', price: 1550, stock: 10 }]
  });

  const categoriesList = [
    { id: 1, name: 'Pure Ghee (খাঁটি গাওয়া ঘি)', slug: 'pure-ghee', items: 3, active: true },
    { id: 2, name: 'Mustard Oil (সরিষার তেল)', slug: 'mustard-oil', items: 4, active: true },
    { id: 3, name: 'Date Jaggery (খেজুরের গুড়)', slug: 'date-jaggery', items: 4, active: true },
    { id: 4, name: 'Ayesha Hair Oil (হারবাল হেয়ার অয়েল)', slug: 'hair-oil', items: 2, active: true },
    { id: 5, name: 'Natural Honey (প্রাকৃতিক মধু)', slug: 'natural-honey', items: 3, active: true },
    { id: 6, name: 'Traditional Shawls (হস্তশিল্পের শাল)', slug: 'traditional-shawls', items: 2, active: true },
    { id: 7, name: 'Traditional Sarees (সিল্ক ও কাত্তান শাড়ি)', slug: 'silk-sarees', items: 2, active: true },
    { id: 8, name: 'Organic Spices (খাঁটি মশলা)', slug: 'organic-spices', items: 5, active: true }
  ];

  const brandsList = [
    { id: 1, name: 'Nafro - Always Pure', slug: 'nafro-always-pure', website: 'https://nafrobd.com', items: 15, active: true },
    { id: 2, name: 'Ayesha Herbal by Nafro', slug: 'ayesha-herbal', website: 'https://nafrobd.com', items: 2, active: true },
    { id: 3, name: 'Nafro Crafts & Sarees', slug: 'nafro-crafts', website: 'https://nafrobd.com', items: 4, active: true }
  ];

  const filteredProducts = products.filter(p => {
    const matchesSearch = p.name.toLowerCase().includes(searchTerm.toLowerCase()) || p.sku.toLowerCase().includes(searchTerm.toLowerCase());
    const matchesCategory = !categoryFilter || p.category === categoryFilter;
    const matchesStock = !stockFilter || p.stock_status === stockFilter || (stockFilter === 'low' && p.stock_quantity <= p.low_stock_threshold);
    return matchesSearch && matchesCategory && matchesStock;
  });

  const handleQuickStockUpdate = (id: number, delta: number) => {
    setProducts(prev => prev.map(p => {
      if (p.id === id) {
        const newQty = Math.max(0, p.stock_quantity + delta);
        return {
          ...p,
          stock_quantity: newQty,
          stock_status: newQty === 0 ? 'out_of_stock' : 'in_stock'
        };
      }
      return p;
    }));
  };

  const handleAddProduct = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newProduct.name) return;

    const created: ProductItem = {
      id: Date.now(),
      name: newProduct.name,
      slug: newProduct.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''),
      sku: 'SHU-NEW-' + Math.floor(100 + Math.random() * 900),
      category: newProduct.category,
      brand: newProduct.brand,
      regular_price: Number(newProduct.price),
      discount_price: null,
      stock_quantity: Number(newProduct.stock),
      stock_status: Number(newProduct.stock) > 0 ? 'in_stock' : 'out_of_stock',
      status: 'active',
      low_stock_threshold: 5,
      is_featured: false,
      is_best_seller: false,
      unit: newProduct.unit,
      variants: newProduct.hasVariants ? newProduct.variants : [],
      images_count: 1
    };

    setProducts([created, ...products]);
    setShowAddProductModal(false);
    setNewProduct({
      name: '',
      category: 'Mustard Oil (সরিষার তেল)',
      brand: 'Shuddho Farm Fresh',
      price: 450,
      stock: 20,
      unit: 'liter',
      hasVariants: false,
      variants: [{ title: '500ml', price: 230, stock: 10 }, { title: '1 Liter', price: 420, stock: 10 }]
    });
  };

  const currentTable = SCHEMA_TABLES.find(t => t.name === selectedTable) || SCHEMA_TABLES[0];

  return (
    <div className="min-h-screen bg-slate-900 text-slate-100 flex flex-col font-sans">
      {/* Top Banner Header */}
      <header className="border-b border-emerald-900/60 bg-slate-950/80 backdrop-blur px-6 py-4 sticky top-0 z-30">
        <div className="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-green-700 flex items-center justify-center text-white shadow-lg shadow-emerald-950/50">
              <Boxes className="w-6 h-6" />
            </div>
            <div>
              <div className="flex items-center gap-2">
                <h1 className="text-lg font-bold tracking-tight text-white">Nafro BD (Always Pure)</h1>
                <span className="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                  PHP 8.2 &bull; Apache Hostinger
                </span>
              </div>
              <p className="text-xs text-slate-400">Pure Food & Traditional Crafts &bull; nafrobd.com</p>
            </div>
          </div>

          <div className="flex items-center gap-3">
            <div className="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-950/40 border border-emerald-800/40 text-emerald-300 text-xs font-medium">
              <span className="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              CURRENT PHASE: 6 (Cart + Quick Order + Checkout)
            </div>
            <div className="px-3 py-1.5 rounded-lg bg-blue-950/40 border border-blue-800/40 text-blue-300 text-xs font-medium flex items-center gap-1.5">
              <CheckCircle2 className="w-3.5 h-3.5" />
              STATUS: OPERATIONAL &amp; VERIFIED
            </div>
          </div>
        </div>
      </header>

      {/* Navigation Tabs */}
      <nav className="border-b border-slate-800 bg-slate-900/90 px-6">
        <div className="max-w-7xl mx-auto flex space-x-1 overflow-x-auto py-2 text-sm">
          {[
            { id: 'storefront', label: 'Storefront, Cart & Checkout (Phase 6 Live)', icon: ShoppingBag },
            { id: 'admin_demo', label: 'Admin Portal Live Preview', icon: Lock },
            { id: 'seo_suite', label: 'Phase 4: SEO & Google Indexing Suite', icon: Globe },
            { id: 'catalog', label: 'Catalog Architecture', icon: Package },
            { id: 'schema', label: 'Database Schema & Seeds', icon: Database },
            { id: 'architecture', label: 'PHP Structure & SEO Service', icon: Server },
            { id: 'deployment', label: 'Hostinger Shared Hosting Guide', icon: FileText },
          ].map(tab => {
            const Icon = tab.icon;
            const isActive = activeTab === tab.id;
            return (
              <button
                key={tab.id}
                onClick={() => setActiveTab(tab.id as any)}
                className={`flex items-center gap-2 px-4 py-2 rounded-lg font-medium transition-all whitespace-nowrap ${
                  isActive 
                    ? 'bg-emerald-600 text-white shadow-md shadow-emerald-950/40' 
                    : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/60'
                }`}
              >
                <Icon className="w-4 h-4" />
                {tab.label}
              </button>
            );
          })}
        </div>
      </nav>

      {/* Main Content Area */}
      <main className="flex-1 max-w-7xl w-full mx-auto p-6">
        {/* CUSTOMER STOREFRONT TAB */}
        {activeTab === 'storefront' && (
          <CustomerStorefront />
        )}

        {/* ADMIN PORTAL LIVE DEMO TAB */}
        {activeTab === 'admin_demo' && (
          <div className="space-y-6">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-950/60 border border-slate-800 p-4 rounded-xl">
              <div>
                <h2 className="text-base font-bold text-white flex items-center gap-2">
                  <Package className="w-4 h-4 text-emerald-400" />
                  Phase 4 Admin Portal &amp; SEO Engine Interactive Test-Drive
                </h2>
                <p className="text-xs text-slate-400 mt-0.5">
                  Test the responsive catalog administration, variations builder, stock controls, and centralized SEO System built in PHP 8.2.
                </p>
              </div>

              {/* View Switcher */}
              <div className="flex items-center gap-2">
                <span className="text-xs text-slate-400">Admin Section:</span>
                {(['products', 'categories', 'brands', 'seo', 'dashboard'] as const).map(sec => (
                  <button
                    key={sec}
                    onClick={() => setAdminSection(sec)}
                    className={`text-xs px-3 py-1.5 rounded-lg border font-medium capitalize transition-all ${
                      adminSection === sec
                        ? 'bg-emerald-600 text-white border-emerald-500 shadow-md shadow-emerald-950/40'
                        : 'bg-slate-900 text-slate-400 border-slate-700 hover:text-white'
                    }`}
                  >
                    {sec === 'seo' ? 'SEO System' : sec}
                  </button>
                ))}
              </div>
            </div>

            {/* Embedded Admin Interface Simulation */}
            <div className="border border-slate-800 rounded-2xl overflow-hidden bg-slate-950 shadow-2xl">
              <div className="flex flex-col md:flex-row min-h-[640px]">
                {/* Sidebar */}
                <aside className="w-full md:w-64 bg-slate-950 border-r border-slate-800 flex flex-col justify-between p-4">
                  <div>
                    {/* Brand Header */}
                    <div className="flex items-center gap-2.5 pb-4 border-b border-slate-800 mb-4">
                      <div className="w-8 h-8 rounded-lg bg-emerald-600 text-white font-bold flex items-center justify-center text-sm">
                        SB
                      </div>
                      <div>
                        <div className="text-sm font-bold text-white">Shuddho Admin</div>
                        <div className="text-[10px] text-emerald-400 font-mono">Phase 4 Active</div>
                      </div>
                    </div>

                    {/* Navigation Items */}
                    <div className="space-y-1 text-xs">
                      <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider px-2 py-1">
                        Core Operations
                      </div>
                      <button
                        onClick={() => setAdminSection('dashboard')}
                        className={`w-full flex items-center justify-between px-3 py-2 rounded-lg font-medium transition-colors ${
                          adminSection === 'dashboard' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-900'
                        }`}
                      >
                        <span className="flex items-center gap-2">
                          <Layers className="w-4 h-4" />
                          Dashboard
                        </span>
                      </button>

                      <div className="text-[10px] font-bold text-emerald-400 uppercase tracking-wider px-2 pt-3 pb-1 flex items-center justify-between">
                        <span>Catalog Management</span>
                        <span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                      </div>
                      
                      <button
                        onClick={() => setAdminSection('products')}
                        className={`w-full flex items-center justify-between px-3 py-2 rounded-lg font-medium transition-colors ${
                          adminSection === 'products' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-900'
                        }`}
                      >
                        <span className="flex items-center gap-2">
                          <Package className="w-4 h-4" />
                          Products
                        </span>
                        <span className="text-[10px] bg-emerald-950 border border-emerald-800 px-1.5 py-0.2 text-emerald-300 rounded">
                          {products.length}
                        </span>
                      </button>

                      <button
                        onClick={() => setAdminSection('categories')}
                        className={`w-full flex items-center justify-between px-3 py-2 rounded-lg font-medium transition-colors ${
                          adminSection === 'categories' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-900'
                        }`}
                      >
                        <span className="flex items-center gap-2">
                          <Tag className="w-4 h-4" />
                          Categories
                        </span>
                        <span className="text-[10px] bg-slate-900 border border-slate-800 px-1.5 py-0.2 text-slate-300 rounded">
                          {categoriesList.length}
                        </span>
                      </button>

                      <button
                        onClick={() => setAdminSection('brands')}
                        className={`w-full flex items-center justify-between px-3 py-2 rounded-lg font-medium transition-colors ${
                          adminSection === 'brands' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-900'
                        }`}
                      >
                        <span className="flex items-center gap-2">
                          <Boxes className="w-4 h-4" />
                          Brands
                        </span>
                        <span className="text-[10px] bg-slate-900 border border-slate-800 px-1.5 py-0.2 text-slate-300 rounded">
                          {brandsList.length}
                        </span>
                      </button>

                      <div className="text-[10px] font-bold text-emerald-400 uppercase tracking-wider px-2 pt-3 pb-1 flex items-center justify-between">
                        <span>SEO &amp; Growth (Phase 4)</span>
                        <span className="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                      </div>

                      <button
                        onClick={() => setAdminSection('seo')}
                        className={`w-full flex items-center justify-between px-3 py-2 rounded-lg font-medium transition-colors ${
                          adminSection === 'seo' ? 'bg-emerald-600 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-900'
                        }`}
                      >
                        <span className="flex items-center gap-2">
                          <Globe className="w-4 h-4" />
                          SEO Settings
                        </span>
                        <span className="text-[10px] bg-emerald-950 border border-emerald-800 px-1.5 py-0.2 text-emerald-300 rounded">
                          Active
                        </span>
                      </button>

                      <div className="text-[10px] font-bold text-slate-500 uppercase tracking-wider px-2 pt-3 pb-1">
                        Future Phases
                      </div>
                      {[
                        { name: 'Customer Storefront', tag: 'Phase 5' },
                        { name: 'Cart & Checkout', tag: 'Phase 6' },
                        { name: 'Order Processing', tag: 'Phase 7' },
                        { name: 'Hostinger Settings', tag: 'Phase 8' },
                      ].map(item => (
                        <div key={item.name} className="flex items-center justify-between px-3 py-2 rounded-lg text-slate-600 cursor-not-allowed">
                          <span>{item.name}</span>
                          <span className="text-[9px] bg-slate-900/60 border border-slate-800 px-1.5 py-0.5 rounded text-slate-500">
                            {item.tag}
                          </span>
                        </div>
                      ))}
                    </div>
                  </div>

                  {/* Admin User Profile */}
                  <div className="pt-4 border-t border-slate-800 mt-4 flex items-center justify-between">
                    <div className="flex items-center gap-2">
                      <div className="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-emerald-400 text-xs">
                        S
                      </div>
                      <div className="text-left">
                        <div className="text-xs font-semibold text-white">Super Admin</div>
                        <div className="text-[10px] text-emerald-400 font-mono">SUPER_ADMIN</div>
                      </div>
                    </div>
                  </div>
                </aside>

                {/* Main Workspace */}
                <div className="flex-1 bg-slate-900/50 flex flex-col">
                  {/* Top Bar */}
                  <div className="h-14 border-b border-slate-800 bg-slate-950/40 px-6 flex items-center justify-between">
                    <div className="text-sm font-bold text-white capitalize flex items-center gap-2">
                      <span>{adminSection} Management</span>
                      <span className="text-xs font-normal text-slate-400">&bull; Route: <code className="text-emerald-400">/admin/{adminSection}</code></span>
                    </div>

                    <div className="flex items-center gap-3">
                      <span className="text-xs text-slate-400 font-mono">BDT (৳) Currency Enabled</span>
                      {adminSection === 'products' && (
                        <button
                          onClick={() => setShowAddProductModal(true)}
                          className="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition-all shadow-md shadow-emerald-950/40"
                        >
                          <Plus className="w-3.5 h-3.5" />
                          Add Product
                        </button>
                      )}
                    </div>
                  </div>

                  {/* Section Content */}
                  <div className="p-6 flex-1 overflow-y-auto">
                    {/* SECTION: PRODUCTS */}
                    {adminSection === 'products' && (
                      <div className="space-y-4">
                        {/* Filters */}
                        <div className="bg-slate-950 border border-slate-800 p-3.5 rounded-xl flex flex-wrap items-center justify-between gap-3">
                          <div className="flex flex-wrap items-center gap-2.5">
                            <div className="relative">
                              <Search className="w-3.5 h-3.5 absolute left-3 top-2.5 text-slate-400" />
                              <input
                                type="text"
                                placeholder="Search name or SKU..."
                                value={searchTerm}
                                onChange={e => setSearchTerm(e.target.value)}
                                className="bg-slate-900 border border-slate-700 rounded-lg pl-8 pr-3 py-1.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 w-48"
                              />
                            </div>

                            <select
                              value={categoryFilter}
                              onChange={e => setCategoryFilter(e.target.value)}
                              className="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-emerald-500"
                            >
                              <option value="">All Categories</option>
                              {categoriesList.map(c => (
                                <option key={c.id} value={c.name}>{c.name}</option>
                              ))}
                            </select>

                            <select
                              value={stockFilter}
                              onChange={e => setStockFilter(e.target.value)}
                              className="bg-slate-900 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-emerald-500"
                            >
                              <option value="">All Stock Status</option>
                              <option value="in_stock">In Stock</option>
                              <option value="low">Low Stock (&le; threshold)</option>
                              <option value="out_of_stock">Out of Stock</option>
                            </select>

                            {(searchTerm || categoryFilter || stockFilter) && (
                              <button
                                onClick={() => { setSearchTerm(''); setCategoryFilter(''); setStockFilter(''); }}
                                className="text-xs text-slate-400 hover:text-white px-2 py-1"
                              >
                                Reset
                              </button>
                            )}
                          </div>

                          <div className="text-xs text-slate-400">
                            Showing <strong className="text-emerald-400">{filteredProducts.length}</strong> of {products.length} items
                          </div>
                        </div>

                        {/* Products Table */}
                        <div className="border border-slate-800 rounded-xl overflow-hidden bg-slate-950">
                          <table className="w-full text-left text-xs border-collapse">
                            <thead>
                              <tr className="border-b border-slate-800 bg-slate-900/60 text-slate-400 font-semibold uppercase text-[10px] tracking-wider">
                                <th className="p-3 pl-4">Product Details</th>
                                <th className="p-3">Category &amp; Brand</th>
                                <th className="p-3">SKU</th>
                                <th className="p-3">Price</th>
                                <th className="p-3 text-center">Stock &amp; Level</th>
                                <th className="p-3 text-center">Variations</th>
                                <th className="p-3 text-right pr-4">Quick Actions</th>
                              </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-800/60">
                              {filteredProducts.map(p => (
                                <tr key={p.id} className="hover:bg-slate-900/40 transition-colors">
                                  <td className="p-3 pl-4">
                                    <div className="font-semibold text-white text-xs">{p.name}</div>
                                    <div className="flex items-center gap-2 mt-1">
                                      {p.is_featured && (
                                        <span className="text-[9px] bg-amber-500/10 text-amber-400 border border-amber-500/20 px-1.5 py-0.2 rounded font-semibold">
                                          Featured
                                        </span>
                                      )}
                                      {p.is_best_seller && (
                                        <span className="text-[9px] bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-1.5 py-0.2 rounded font-semibold">
                                          Best Seller
                                        </span>
                                      )}
                                      <span className="text-[10px] text-slate-500 font-mono">
                                        {p.images_count} photo(s)
                                      </span>
                                    </div>
                                  </td>
                                  <td className="p-3">
                                    <div className="text-slate-300">{p.category}</div>
                                    <div className="text-[11px] text-slate-500">{p.brand}</div>
                                  </td>
                                  <td className="p-3 font-mono text-emerald-300 text-[11px]">
                                    {p.sku}
                                  </td>
                                  <td className="p-3">
                                    <div className="font-semibold text-emerald-400">
                                      ৳{p.discount_price ?? p.regular_price}
                                    </div>
                                    {p.discount_price && (
                                      <div className="text-[10px] text-slate-500 line-through">
                                        ৳{p.regular_price}
                                      </div>
                                    )}
                                  </td>
                                  <td className="p-3 text-center">
                                    <div className="flex items-center justify-center gap-1.5">
                                      <button
                                        onClick={() => handleQuickStockUpdate(p.id, -1)}
                                        className="w-5 h-5 rounded bg-slate-800 text-slate-300 hover:bg-slate-700 flex items-center justify-center font-bold text-xs"
                                        title="Decrease stock"
                                      >
                                        -
                                      </button>
                                      <span className="font-mono font-bold px-1.5 text-white">
                                        {p.stock_quantity}
                                      </span>
                                      <button
                                        onClick={() => handleQuickStockUpdate(p.id, 1)}
                                        className="w-5 h-5 rounded bg-slate-800 text-slate-300 hover:bg-slate-700 flex items-center justify-center font-bold text-xs"
                                        title="Increase stock"
                                      >
                                        +
                                      </button>
                                    </div>
                                    <div className="mt-1">
                                      {p.stock_quantity === 0 ? (
                                        <span className="text-[9px] bg-red-950 text-red-400 border border-red-800 px-1.5 py-0.5 rounded font-semibold uppercase">
                                          Out of Stock
                                        </span>
                                      ) : p.stock_quantity <= p.low_stock_threshold ? (
                                        <span className="text-[9px] bg-amber-950 text-amber-400 border border-amber-800 px-1.5 py-0.5 rounded font-semibold">
                                          Low Stock
                                        </span>
                                      ) : (
                                        <span className="text-[9px] bg-emerald-950 text-emerald-400 border border-emerald-800 px-1.5 py-0.5 rounded font-semibold">
                                          In Stock
                                        </span>
                                      )}
                                    </div>
                                  </td>
                                  <td className="p-3 text-center">
                                    {p.variants.length > 0 ? (
                                      <button
                                        onClick={() => setSelectedProductVariants(p)}
                                        className="text-[11px] bg-slate-900 hover:bg-slate-800 border border-slate-700 text-emerald-400 px-2 py-1 rounded transition-colors"
                                      >
                                        {p.variants.length} Sizes &rsaquo;
                                      </button>
                                    ) : (
                                      <span className="text-slate-600 text-[11px]">Single Item</span>
                                    )}
                                  </td>
                                  <td className="p-3 text-right pr-4">
                                    <div className="flex items-center justify-end gap-1.5">
                                      <button
                                        onClick={() => setSelectedProductVariants(p)}
                                        className="px-2 py-1 rounded bg-slate-900 border border-slate-700 text-slate-300 hover:text-white text-[11px]"
                                        title="Edit Variations"
                                      >
                                        Edit
                                      </button>
                                      <button
                                        onClick={() => setProducts(prev => prev.filter(item => item.id !== p.id))}
                                        className="p-1 rounded text-slate-500 hover:text-red-400"
                                        title="Delete"
                                      >
                                        <Trash2 className="w-3.5 h-3.5" />
                                      </button>
                                    </div>
                                  </td>
                                </tr>
                              ))}
                            </tbody>
                          </table>
                        </div>
                      </div>
                    )}

                    {/* SECTION: CATEGORIES */}
                    {adminSection === 'categories' && (
                      <div className="space-y-4">
                        <div className="flex items-center justify-between bg-slate-950 border border-slate-800 p-4 rounded-xl">
                          <div>
                            <h3 className="text-sm font-bold text-white">Food Categories Hierarchy</h3>
                            <p className="text-xs text-slate-400">Pure food taxonomy engineered for SEO and fast browsing</p>
                          </div>
                          <span className="text-xs text-emerald-400 bg-emerald-950 border border-emerald-800 px-2.5 py-1 rounded">
                            {categoriesList.length} Active Categories
                          </span>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                          {categoriesList.map(cat => (
                            <div key={cat.id} className="bg-slate-950 border border-slate-800 p-4 rounded-xl flex flex-col justify-between hover:border-slate-700 transition-all">
                              <div>
                                <div className="flex items-center justify-between mb-2">
                                  <span className="w-8 h-8 rounded-lg bg-emerald-900/30 text-emerald-400 flex items-center justify-center font-bold text-xs border border-emerald-800/40">
                                    #{cat.id}
                                  </span>
                                  <span className="text-[10px] bg-emerald-950 text-emerald-400 border border-emerald-800 px-1.5 py-0.5 rounded font-semibold">
                                    Active
                                  </span>
                                </div>
                                <h4 className="text-sm font-bold text-white mb-1">{cat.name}</h4>
                                <code className="text-[11px] text-slate-500 font-mono">/category/{cat.slug}</code>
                              </div>
                              <div className="pt-3 border-t border-slate-800 mt-3 flex items-center justify-between text-xs text-slate-400">
                                <span>{cat.items} products</span>
                                <span className="text-emerald-400 text-[11px] font-semibold">Ready</span>
                              </div>
                            </div>
                          ))}
                        </div>
                      </div>
                    )}

                    {/* SECTION: BRANDS */}
                    {adminSection === 'brands' && (
                      <div className="space-y-4">
                        <div className="flex items-center justify-between bg-slate-950 border border-slate-800 p-4 rounded-xl">
                          <div>
                            <h3 className="text-sm font-bold text-white">Producer &amp; Supplier Brands</h3>
                            <p className="text-xs text-slate-400">Trusted originators for 100% natural and safe food products</p>
                          </div>
                          <span className="text-xs text-emerald-400 bg-emerald-950 border border-emerald-800 px-2.5 py-1 rounded">
                            {brandsList.length} Verified Brands
                          </span>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                          {brandsList.map(b => (
                            <div key={b.id} className="bg-slate-950 border border-slate-800 p-5 rounded-xl hover:border-slate-700 transition-all">
                              <div className="flex items-center gap-3 mb-3">
                                <div className="w-10 h-10 rounded-xl bg-slate-900 border border-slate-700 flex items-center justify-center font-bold text-emerald-400 text-sm">
                                  {b.name.charAt(0)}
                                </div>
                                <div>
                                  <h4 className="text-sm font-bold text-white">{b.name}</h4>
                                  <span className="text-[10px] text-slate-500 font-mono">slug: {b.slug}</span>
                                </div>
                              </div>
                              <div className="text-xs text-slate-400 mb-3">
                                Official Partner: <span className="text-blue-400 hover:underline">{b.website}</span>
                              </div>
                              <div className="pt-3 border-t border-slate-800 flex items-center justify-between text-xs">
                                <span className="text-slate-500">{b.items} Catalog items</span>
                                <span className="text-emerald-400 font-semibold text-[11px]">&bull; Verified</span>
                              </div>
                            </div>
                          ))}
                        </div>
                      </div>
                    )}

                    {/* SECTION: SEO SETTINGS (PHASE 4 ACTIVE) */}
                    {adminSection === 'seo' && (
                      <div className="space-y-6">
                        {seoSavedNotice && (
                          <div className="bg-emerald-950/60 border border-emerald-500/50 text-emerald-300 px-4 py-3 rounded-xl text-xs flex items-center justify-between shadow-lg">
                            <span className="flex items-center gap-2">
                              <CheckCircle2 className="w-4 h-4 text-emerald-400" />
                              SEO settings, Search Console verification, and structured data synchronized successfully.
                            </span>
                            <button onClick={() => setSeoSavedNotice(false)} className="text-emerald-400 hover:text-white">
                              <X className="w-4 h-4" />
                            </button>
                          </div>
                        )}

                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-950 border border-slate-800 p-4 rounded-xl">
                          <div>
                            <h3 className="text-sm font-bold text-white flex items-center gap-2">
                              <Globe className="w-4 h-4 text-emerald-400" />
                              Website SEO, Meta &amp; Verification Center
                            </h3>
                            <p className="text-xs text-slate-400">Controls canonical URLs, Open Graph cards, Schema.org JSON-LD, GA4 &amp; robots directives</p>
                          </div>
                          <div className="flex items-center gap-2 text-xs">
                            <button
                              onClick={() => { setActiveTab('seo_suite'); }}
                              className="px-3 py-1.5 rounded-lg bg-emerald-600/20 text-emerald-300 border border-emerald-500/30 hover:bg-emerald-600/30 font-medium transition-all"
                            >
                              Launch SEO Diagnostic Suite &rarr;
                            </button>
                          </div>
                        </div>

                        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                          {/* Left 2 Cols: Settings Form */}
                          <div className="lg:col-span-2 space-y-5">
                            {/* Card 1: Core Search Metadata */}
                            <div className="bg-slate-950 border border-slate-800 p-5 rounded-xl space-y-4">
                              <h4 className="text-xs font-bold text-white uppercase tracking-wider text-emerald-400 border-b border-slate-800 pb-2">
                                1. Site Identity &amp; Primary Search Metadata
                              </h4>

                              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Site / Brand Name *</label>
                                  <input
                                    type="text"
                                    value={seoSettings.site_name}
                                    onChange={e => setSeoSettings({ ...seoSettings, site_name: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Canonical Base URL</label>
                                  <input
                                    type="url"
                                    value={seoSettings.canonical_base_url}
                                    onChange={e => setSeoSettings({ ...seoSettings, canonical_base_url: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                              </div>

                              <div className="text-xs">
                                <div className="flex justify-between items-center mb-1">
                                  <label className="text-slate-400 font-semibold">Homepage SEO Title *</label>
                                  <span className={`text-[10px] font-mono ${seoSettings.site_title.length > 60 ? 'text-red-400' : 'text-slate-500'}`}>
                                    {seoSettings.site_title.length} / 60 chars (Recommended)
                                  </span>
                                </div>
                                <input
                                  type="text"
                                  value={seoSettings.site_title}
                                  onChange={e => setSeoSettings({ ...seoSettings, site_title: e.target.value })}
                                  className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                />
                              </div>

                              <div className="text-xs">
                                <div className="flex justify-between items-center mb-1">
                                  <label className="text-slate-400 font-semibold">Homepage Meta Description *</label>
                                  <span className={`text-[10px] font-mono ${seoSettings.site_description.length > 160 ? 'text-red-400' : 'text-slate-500'}`}>
                                    {seoSettings.site_description.length} / 160 chars
                                  </span>
                                </div>
                                <textarea
                                  rows={3}
                                  value={seoSettings.site_description}
                                  onChange={e => setSeoSettings({ ...seoSettings, site_description: e.target.value })}
                                  className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                />
                              </div>

                              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Default Keywords</label>
                                  <input
                                    type="text"
                                    value={seoSettings.default_keywords}
                                    onChange={e => setSeoSettings({ ...seoSettings, default_keywords: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Default Robots Policy</label>
                                  <select
                                    value={seoSettings.default_robots_policy}
                                    onChange={e => setSeoSettings({ ...seoSettings, default_robots_policy: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  >
                                    <option value="index, follow">index, follow (Standard Production)</option>
                                    <option value="noindex, follow">noindex, follow (Staging)</option>
                                    <option value="noindex, nofollow">noindex, nofollow (Private Maintenance)</option>
                                  </select>
                                </div>
                              </div>
                            </div>

                            {/* Card 2: Verification & Analytics */}
                            <div className="bg-slate-950 border border-slate-800 p-5 rounded-xl space-y-4">
                              <h4 className="text-xs font-bold text-white uppercase tracking-wider text-emerald-400 border-b border-slate-800 pb-2">
                                2. Google Verification &amp; Tracking Codes
                              </h4>

                              <div className="text-xs">
                                <label className="block text-slate-400 font-semibold mb-1">Google Search Console Verification Code</label>
                                <input
                                  type="text"
                                  placeholder="e.g. google-site-verification=abcdef12345"
                                  value={seoSettings.google_search_console_code}
                                  onChange={e => setSeoSettings({ ...seoSettings, google_search_console_code: e.target.value })}
                                  className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono text-xs focus:outline-none focus:border-emerald-500"
                                />
                                <span className="text-[10px] text-slate-500 mt-1 block">Injected as &lt;meta name="google-site-verification" content="..."&gt; on all pages</span>
                              </div>

                              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Google Analytics 4 (GA4) ID</label>
                                  <input
                                    type="text"
                                    placeholder="G-XXXXXXXXXX"
                                    value={seoSettings.google_analytics_id}
                                    onChange={e => setSeoSettings({ ...seoSettings, google_analytics_id: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Facebook Pixel ID</label>
                                  <input
                                    type="text"
                                    placeholder="e.g. 123456789012345"
                                    value={seoSettings.facebook_pixel_id}
                                    onChange={e => setSeoSettings({ ...seoSettings, facebook_pixel_id: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                              </div>
                            </div>

                            {/* Card 3: Organization Structured Data */}
                            <div className="bg-slate-950 border border-slate-800 p-5 rounded-xl space-y-4">
                              <h4 className="text-xs font-bold text-white uppercase tracking-wider text-emerald-400 border-b border-slate-800 pb-2">
                                3. Organization Schema.org &amp; Knowledge Graph
                              </h4>

                              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Legal Organization Name</label>
                                  <input
                                    type="text"
                                    value={seoSettings.organization_name}
                                    onChange={e => setSeoSettings({ ...seoSettings, organization_name: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Customer Support Phone</label>
                                  <input
                                    type="text"
                                    value={seoSettings.support_phone}
                                    onChange={e => setSeoSettings({ ...seoSettings, support_phone: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                              </div>

                              <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Official Support Email</label>
                                  <input
                                    type="email"
                                    value={seoSettings.support_email}
                                    onChange={e => setSeoSettings({ ...seoSettings, support_email: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                                <div>
                                  <label className="block text-slate-400 font-semibold mb-1">Office Address (Dhaka, BD)</label>
                                  <input
                                    type="text"
                                    value={seoSettings.company_address}
                                    onChange={e => setSeoSettings({ ...seoSettings, company_address: e.target.value })}
                                    className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>

                          {/* Right Col: Google Preview & Action Button */}
                          <div className="space-y-5">
                            {/* Live Google SERP Preview Widget */}
                            <div className="bg-slate-950 border border-slate-800 p-5 rounded-xl space-y-3">
                              <div className="flex items-center justify-between border-b border-slate-800 pb-2">
                                <h4 className="text-xs font-bold text-white flex items-center gap-1.5">
                                  <Search className="w-3.5 h-3.5 text-blue-400" />
                                  Google Search Snippet
                                </h4>
                                <div className="flex items-center gap-1 bg-slate-900 p-0.5 rounded border border-slate-800 text-[10px]">
                                  <button
                                    onClick={() => setSerpDevice('desktop')}
                                    className={`px-1.5 py-0.5 rounded ${serpDevice === 'desktop' ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-400'}`}
                                  >
                                    <Monitor className="w-3 h-3" />
                                  </button>
                                  <button
                                    onClick={() => setSerpDevice('mobile')}
                                    className={`px-1.5 py-0.5 rounded ${serpDevice === 'mobile' ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-400'}`}
                                  >
                                    <Smartphone className="w-3 h-3" />
                                  </button>
                                </div>
                              </div>

                              {/* Google Snippet Box */}
                              <div className="bg-white rounded-lg p-3.5 text-left border border-slate-200 font-sans shadow-sm">
                                <div className="flex items-center gap-2 mb-1">
                                  <div className="w-4 h-4 rounded-full bg-emerald-700 text-white flex items-center justify-center text-[9px] font-bold">
                                    SB
                                  </div>
                                  <div className="text-[11px] text-slate-800 leading-none">
                                    <span className="font-medium">{seoSettings.site_name}</span>
                                    <span className="text-slate-500 ml-1 font-mono text-[10px]">{seoSettings.canonical_base_url || 'https://shuddhobazar.com'}</span>
                                  </div>
                                </div>

                                <div className="text-[#1a0dab] hover:underline font-normal text-sm leading-snug cursor-pointer line-clamp-1 mb-1 font-sans">
                                  {seoSettings.site_title || 'Shuddho Bazar - 100% Pure Food in Bangladesh'}
                                </div>

                                <div className="text-[#4d5156] text-[11px] leading-relaxed line-clamp-2">
                                  {seoSettings.site_description || 'Buy pure organic grocery products in Bangladesh.'}
                                </div>
                              </div>

                              <div className="text-[10px] text-slate-500 leading-tight">
                                &bull; Server-side generated with clean canonical tag<br/>
                                &bull; Query parameters stripped to avoid duplicate penalties
                              </div>
                            </div>

                            {/* Quick Endpoints */}
                            <div className="bg-slate-950 border border-slate-800 p-4 rounded-xl space-y-2 text-xs">
                              <div className="text-slate-400 font-semibold text-[11px]">Direct Public SEO Endpoints</div>
                              <div className="flex flex-col gap-1.5 font-mono text-[11px]">
                                <a href="/sitemap.xml" target="_blank" className="flex items-center justify-between p-2 rounded bg-slate-900 border border-slate-800 text-emerald-400 hover:border-emerald-600 transition-colors">
                                  <span>/sitemap.xml</span>
                                  <ExternalLink className="w-3 h-3" />
                                </a>
                                <a href="/robots.txt" target="_blank" className="flex items-center justify-between p-2 rounded bg-slate-900 border border-slate-800 text-emerald-400 hover:border-emerald-600 transition-colors">
                                  <span>/robots.txt</span>
                                  <ExternalLink className="w-3 h-3" />
                                </a>
                              </div>
                            </div>

                            {/* Save Settings Button */}
                            <button
                              onClick={() => {
                                setSeoSavedNotice(true);
                                setTimeout(() => setSeoSavedNotice(false), 4000);
                              }}
                              className="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3 px-4 rounded-xl text-xs flex items-center justify-center gap-2 shadow-lg shadow-emerald-950/50 transition-all cursor-pointer"
                            >
                              <CheckCircle2 className="w-4 h-4" />
                              Save &amp; Deploy SEO Settings
                            </button>
                          </div>
                        </div>
                      </div>
                    )}

                    {/* SECTION: DASHBOARD */}
                    {adminSection === 'dashboard' && (
                      <div className="space-y-6">
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                          <div className="bg-slate-950 border border-slate-800 p-4 rounded-xl">
                            <div className="text-xs text-slate-400 font-medium">Total Products</div>
                            <div className="text-2xl font-bold font-mono text-white mt-1">{products.length}</div>
                            <div className="text-[11px] text-emerald-400 mt-1">&uarr; Catalog active in Phase 3</div>
                          </div>
                          <div className="bg-slate-950 border border-slate-800 p-4 rounded-xl">
                            <div className="text-xs text-slate-400 font-medium">Packaging Variants</div>
                            <div className="text-2xl font-bold font-mono text-white mt-1">
                              {products.reduce((acc, p) => acc + p.variants.length, 0)}
                            </div>
                            <div className="text-[11px] text-slate-500 mt-1">Across oil, honey &amp; ghee</div>
                          </div>
                          <div className="bg-slate-950 border border-slate-800 p-4 rounded-xl">
                            <div className="text-xs text-slate-400 font-medium">Low Stock Warning</div>
                            <div className="text-2xl font-bold font-mono text-amber-400 mt-1">
                              {products.filter(p => p.stock_quantity <= p.low_stock_threshold && p.stock_quantity > 0).length}
                            </div>
                            <div className="text-[11px] text-amber-500/80 mt-1">Requires restock soon</div>
                          </div>
                          <div className="bg-slate-950 border border-slate-800 p-4 rounded-xl">
                            <div className="text-xs text-slate-400 font-medium">Out of Stock</div>
                            <div className="text-2xl font-bold font-mono text-red-400 mt-1">
                              {products.filter(p => p.stock_quantity === 0).length}
                            </div>
                            <div className="text-[11px] text-red-400/80 mt-1">0 inventory units</div>
                          </div>
                        </div>

                        <div className="bg-slate-950 border border-slate-800 p-5 rounded-xl">
                          <h4 className="text-sm font-bold text-white mb-2">Phase 3 Architectural Readiness</h4>
                          <p className="text-xs text-slate-400 leading-relaxed">
                            The catalog models (`Product`, `ProductVariant`, `ProductImage`, `Category`, `Brand`) are fully bound to the MySQL schema. Automated SKU generation, WebP image resizing, and CSRF-protected controllers are ready for deployment on Hostinger shared hosting.
                          </p>
                        </div>
                      </div>
                    )}
                  </div>
                </div>
              </div>
            </div>

            {/* Modal: View & Edit Variations */}
            {selectedProductVariants && (
              <div className="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4">
                <div className="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                  <div className="flex items-center justify-between border-b border-slate-800 pb-3">
                    <div>
                      <h3 className="text-sm font-bold text-white">{selectedProductVariants.name}</h3>
                      <p className="text-xs text-slate-400">Packaging Sizes &amp; Bottle Variations</p>
                    </div>
                    <button
                      onClick={() => setSelectedProductVariants(null)}
                      className="text-slate-400 hover:text-white"
                    >
                      <X className="w-5 h-5" />
                    </button>
                  </div>

                  <div className="space-y-2">
                    {selectedProductVariants.variants.map((v, i) => (
                      <div key={i} className="flex items-center justify-between bg-slate-950 p-3 rounded-lg border border-slate-800 text-xs">
                        <span className="font-semibold text-white">{v.title}</span>
                        <div className="flex items-center gap-3 font-mono">
                          <span className="text-emerald-400 font-bold">৳{v.price}</span>
                          <span className="text-slate-400">({v.stock} in stock)</span>
                        </div>
                      </div>
                    ))}
                    {selectedProductVariants.variants.length === 0 && (
                      <p className="text-xs text-slate-500 py-4 text-center">No variations configured for this item.</p>
                    )}
                  </div>

                  <button
                    onClick={() => setSelectedProductVariants(null)}
                    className="w-full bg-slate-800 hover:bg-slate-700 text-white font-semibold py-2 rounded-lg text-xs"
                  >
                    Close Variations
                  </button>
                </div>
              </div>
            )}

            {/* Modal: Add Product */}
            {showAddProductModal && (
              <div className="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4">
                <div className="bg-slate-900 border border-slate-800 rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
                  <div className="flex items-center justify-between border-b border-slate-800 pb-3">
                    <div>
                      <h3 className="text-sm font-bold text-white">Add New Food Product</h3>
                      <p className="text-xs text-slate-400">Create mustard oil, honey, ghee or grocery item</p>
                    </div>
                    <button
                      onClick={() => setShowAddProductModal(false)}
                      className="text-slate-400 hover:text-white"
                    >
                      <X className="w-5 h-5" />
                    </button>
                  </div>

                  <form onSubmit={handleAddProduct} className="space-y-4 text-xs">
                    <div>
                      <label className="block text-slate-400 font-semibold mb-1">Product Title *</label>
                      <input
                        type="text"
                        required
                        placeholder="e.g. 100% Pure Kalijira Honey (কালোজিরা মধু)"
                        value={newProduct.name}
                        onChange={e => setNewProduct({ ...newProduct, name: e.target.value })}
                        className="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                      />
                    </div>

                    <div className="grid grid-cols-2 gap-3">
                      <div>
                        <label className="block text-slate-400 font-semibold mb-1">Category *</label>
                        <select
                          value={newProduct.category}
                          onChange={e => setNewProduct({ ...newProduct, category: e.target.value })}
                          className="w-full bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-2 text-white focus:outline-none focus:border-emerald-500"
                        >
                          {categoriesList.map(c => (
                            <option key={c.id} value={c.name}>{c.name}</option>
                          ))}
                        </select>
                      </div>

                      <div>
                        <label className="block text-slate-400 font-semibold mb-1">Brand</label>
                        <select
                          value={newProduct.brand}
                          onChange={e => setNewProduct({ ...newProduct, brand: e.target.value })}
                          className="w-full bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-2 text-white focus:outline-none focus:border-emerald-500"
                        >
                          {brandsList.map(b => (
                            <option key={b.id} value={b.name}>{b.name}</option>
                          ))}
                        </select>
                      </div>
                    </div>

                    <div className="grid grid-cols-3 gap-3">
                      <div>
                        <label className="block text-slate-400 font-semibold mb-1">Price (৳ BDT) *</label>
                        <input
                          type="number"
                          required
                          value={newProduct.price}
                          onChange={e => setNewProduct({ ...newProduct, price: Number(e.target.value) })}
                          className="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                        />
                      </div>

                      <div>
                        <label className="block text-slate-400 font-semibold mb-1">Stock Quantity *</label>
                        <input
                          type="number"
                          required
                          value={newProduct.stock}
                          onChange={e => setNewProduct({ ...newProduct, stock: Number(e.target.value) })}
                          className="w-full bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-emerald-500"
                        />
                      </div>

                      <div>
                        <label className="block text-slate-400 font-semibold mb-1">Unit</label>
                        <select
                          value={newProduct.unit}
                          onChange={e => setNewProduct({ ...newProduct, unit: e.target.value })}
                          className="w-full bg-slate-950 border border-slate-700 rounded-lg px-2.5 py-2 text-white focus:outline-none focus:border-emerald-500"
                        >
                          <option value="liter">Liter</option>
                          <option value="kg">kg</option>
                          <option value="ml">ml</option>
                          <option value="gm">gm</option>
                          <option value="pcs">pcs</option>
                        </select>
                      </div>
                    </div>

                    <div className="pt-2">
                      <label className="flex items-center gap-2 cursor-pointer text-slate-300">
                        <input
                          type="checkbox"
                          checked={newProduct.hasVariants}
                          onChange={e => setNewProduct({ ...newProduct, hasVariants: e.target.checked })}
                          className="rounded text-emerald-600 focus:ring-0"
                        />
                        <span>Enable Multiple Packaging Sizes (500ml, 1L, etc.)</span>
                      </label>
                    </div>

                    <div className="pt-3 border-t border-slate-800 flex gap-2">
                      <button
                        type="submit"
                        className="flex-1 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2 rounded-lg text-xs transition-all shadow-md shadow-emerald-950/40"
                      >
                        Publish to Catalog
                      </button>
                      <button
                        type="button"
                        onClick={() => setShowAddProductModal(false)}
                        className="px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold py-2 rounded-lg text-xs"
                      >
                        Cancel
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            )}
          </div>
        )}

        {/* PHASE 4: SEO & GOOGLE INDEXING SUITE */}
        {activeTab === 'seo_suite' && (
          <div className="space-y-6">
            {/* Header Banner */}
            <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6">
              <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                  <div className="flex items-center gap-2 mb-1">
                    <span className="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                      Phase 4 Active
                    </span>
                    <h2 className="text-lg font-bold text-white flex items-center gap-2">
                      <Globe className="w-5 h-5 text-emerald-400" />
                      SEO Architecture &amp; Google Indexing Diagnostic Suite
                    </h2>
                  </div>
                  <p className="text-xs text-slate-400 max-w-3xl leading-relaxed">
                    Test and verify canonical URLs, Schema.org JSON-LD with multi-variation offers, Google Search Console verification, dynamic XML sitemaps with image extensions, and robots.txt crawler policies implemented in PHP 8.2.
                  </p>
                </div>

                <div className="flex items-center gap-2 shrink-0">
                  <button
                    onClick={() => { setActiveTab('admin_demo'); setAdminSection('seo'); }}
                    className="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold flex items-center gap-1.5 transition-all shadow-md shadow-emerald-950/40"
                  >
                    <Lock className="w-3.5 h-3.5" />
                    Configure in Admin Portal &rarr;
                  </button>
                </div>
              </div>

              {/* Diagnostic Sub-navigation */}
              <div className="flex items-center gap-1 overflow-x-auto border-t border-slate-800/80 pt-4 mt-5 text-xs font-medium">
                {[
                  { id: 'serp', label: 'Google SERP Simulator', icon: Search },
                  { id: 'schemas', label: 'Schema.org JSON-LD', icon: Code2 },
                  { id: 'sitemap', label: 'Dynamic XML Sitemap', icon: FileText },
                  { id: 'robots', label: 'Robots.txt & Crawler Test', icon: ShieldCheck },
                  { id: 'social', label: 'Social Share Cards (OG)', icon: Share2 },
                  { id: 'canonical', label: 'Canonical URL Resolver', icon: ExternalLink },
                ].map(sub => {
                  const Icon = sub.icon;
                  const isCurrent = seoSuiteTab === sub.id;
                  return (
                    <button
                      key={sub.id}
                      onClick={() => setSeoSuiteTab(sub.id as any)}
                      className={`flex items-center gap-2 px-3 py-1.5 rounded-lg whitespace-nowrap transition-all ${
                        isCurrent
                          ? 'bg-emerald-600 text-white shadow-sm font-semibold'
                          : 'text-slate-400 hover:text-white hover:bg-slate-900'
                      }`}
                    >
                      <Icon className="w-3.5 h-3.5" />
                      {sub.label}
                    </button>
                  );
                })}
              </div>
            </div>

            {/* SUB-VIEW 1: SERP SIMULATOR */}
            {seoSuiteTab === 'serp' && (
              <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div className="lg:col-span-2 space-y-4">
                  <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6">
                    <div className="flex items-center justify-between border-b border-slate-800 pb-3 mb-4">
                      <div>
                        <h3 className="text-sm font-bold text-white">Google Search Results Preview</h3>
                        <p className="text-xs text-slate-400">Authentic reproduction of desktop &amp; mobile Google search results</p>
                      </div>
                      <div className="flex items-center gap-1 bg-slate-900 p-1 rounded-lg border border-slate-800 text-xs">
                        <button
                          onClick={() => setSerpDevice('desktop')}
                          className={`flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-medium ${serpDevice === 'desktop' ? 'bg-emerald-600 text-white' : 'text-slate-400'}`}
                        >
                          <Monitor className="w-3.5 h-3.5" />
                          Desktop
                        </button>
                        <button
                          onClick={() => setSerpDevice('mobile')}
                          className={`flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-medium ${serpDevice === 'mobile' ? 'bg-emerald-600 text-white' : 'text-slate-400'}`}
                        >
                          <Smartphone className="w-3.5 h-3.5" />
                          Mobile
                        </button>
                      </div>
                    </div>

                    {/* Google SERP Card */}
                    <div className={`bg-white rounded-xl p-5 border border-slate-300 shadow-sm text-left font-sans ${serpDevice === 'mobile' ? 'max-w-md mx-auto' : ''}`}>
                      <div className="flex items-center gap-2 mb-1.5">
                        <div className="w-5 h-5 rounded-full bg-[#15803d] text-white flex items-center justify-center text-[10px] font-bold">
                          SB
                        </div>
                        <div className="text-[12px] text-[#202124] leading-none overflow-hidden text-ellipsis whitespace-nowrap">
                          <span className="font-medium">{seoSettings.site_name}</span>
                          <span className="text-[#5f6368] ml-1 font-mono text-[11px]">
                            https://shuddhobazar.com &rsaquo; product &rsaquo; {selectedSeoProduct.slug}
                          </span>
                        </div>
                      </div>

                      <div className="text-[#1a0dab] hover:underline font-normal text-lg leading-snug cursor-pointer mb-1.5">
                        {selectedSeoProduct.name} - Shuddho Farm Fresh | {seoSettings.site_name}
                      </div>

                      {/* Google Rich Snippet Attributes (Price & Stock) */}
                      <div className="flex items-center gap-3 text-xs text-[#5f6368] mb-1.5 py-0.5 border-y border-slate-100">
                        <span className="font-semibold text-emerald-800">৳{selectedSeoProduct.discount_price ?? selectedSeoProduct.regular_price} BDT</span>
                        <span>&bull;</span>
                        <span className="text-emerald-700 font-medium">In stock</span>
                        <span>&bull;</span>
                        <span>Brand: {selectedSeoProduct.brand}</span>
                      </div>

                      <div className="text-[#4d5156] text-[13px] leading-relaxed">
                        Buy 100% pure {selectedSeoProduct.name} online from {selectedSeoProduct.brand} at {seoSettings.site_name}. Guaranteed authentic purity with fast Cash on Delivery across Bangladesh.
                      </div>
                    </div>

                    {/* Quality Insights */}
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5 text-xs">
                      <div className="bg-slate-900 border border-slate-800 p-3 rounded-lg">
                        <div className="text-slate-400 text-[11px]">Canonical URL</div>
                        <code className="text-emerald-400 font-mono text-[10px] break-all">/product/{selectedSeoProduct.slug}</code>
                      </div>
                      <div className="bg-slate-900 border border-slate-800 p-3 rounded-lg">
                        <div className="text-slate-400 text-[11px]">Robots Directive</div>
                        <span className="text-emerald-400 font-mono font-semibold">index, follow</span>
                      </div>
                      <div className="bg-slate-900 border border-slate-800 p-3 rounded-lg">
                        <div className="text-slate-400 text-[11px]">Structured Data</div>
                        <span className="text-emerald-400 font-medium">Product + BreadcrumbList</span>
                      </div>
                    </div>
                  </div>
                </div>

                {/* Right: Select Product to Inspect */}
                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5 space-y-3">
                  <h4 className="text-xs font-bold text-white uppercase tracking-wider text-slate-400">
                    Inspect Product Snippet
                  </h4>
                  <div className="space-y-1.5">
                    {products.map(p => (
                      <button
                        key={p.id}
                        onClick={() => setSelectedSeoProduct(p)}
                        className={`w-full text-left p-3 rounded-xl border text-xs transition-all ${
                          selectedSeoProduct.id === p.id
                            ? 'bg-emerald-950/60 border-emerald-500 text-white'
                            : 'bg-slate-900/60 border-slate-800 text-slate-300 hover:border-slate-700'
                        }`}
                      >
                        <div className="font-semibold">{p.name}</div>
                        <div className="flex items-center justify-between text-[11px] text-slate-500 mt-1 font-mono">
                          <span>৳{p.discount_price ?? p.regular_price}</span>
                          <span>{p.variants.length} size variants</span>
                        </div>
                      </button>
                    ))}
                  </div>
                </div>
              </div>
            )}

            {/* SUB-VIEW 2: SCHEMA.ORG JSON-LD */}
            {seoSuiteTab === 'schemas' && (
              <div className="space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-3 bg-slate-950 border border-slate-800 p-4 rounded-xl">
                  <div>
                    <h3 className="text-sm font-bold text-white">Schema.org JSON-LD Structured Data Validator</h3>
                    <p className="text-xs text-slate-400">Embedded in &lt;script type="application/ld+json"&gt; in every server-rendered page</p>
                  </div>

                  <div className="flex items-center gap-1.5 bg-slate-900 p-1 rounded-lg border border-slate-800 text-xs">
                    {(['product', 'organization', 'breadcrumbs', 'website', 'category'] as const).map(type => (
                      <button
                        key={type}
                        onClick={() => setActiveSchemaType(type)}
                        className={`px-3 py-1 rounded capitalize font-medium transition-all ${
                          activeSchemaType === type ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-400 hover:text-white'
                        }`}
                      >
                        {type}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5 overflow-hidden">
                  <div className="flex items-center justify-between pb-3 border-b border-slate-800 mb-3 text-xs">
                    <span className="font-mono text-emerald-400 font-semibold">
                      Schema Type: {activeSchemaType.toUpperCase()} (https://schema.org/{activeSchemaType === 'breadcrumbs' ? 'BreadcrumbList' : activeSchemaType === 'category' ? 'ItemList' : activeSchemaType.charAt(0).toUpperCase() + activeSchemaType.slice(1)})
                    </span>
                    <span className="text-xs px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                      Validated JSON-LD
                    </span>
                  </div>

                  <pre className="font-mono text-xs text-emerald-300 bg-slate-900 p-4 rounded-xl overflow-x-auto leading-relaxed border border-slate-800 max-h-[480px]">
                    {activeSchemaType === 'product' && JSON.stringify({
                      "@context": "https://schema.org",
                      "@type": "Product",
                      "name": selectedSeoProduct.name,
                      "description": `Order 100% pure ${selectedSeoProduct.name} from ${selectedSeoProduct.brand}. Premium organic food with fast Cash on Delivery in Bangladesh.`,
                      "sku": selectedSeoProduct.sku,
                      "brand": {
                        "@type": "Brand",
                        "name": selectedSeoProduct.brand
                      },
                      "url": `https://shuddhobazar.com/product/${selectedSeoProduct.slug}`,
                      "offers": selectedSeoProduct.variants.length > 0 ? selectedSeoProduct.variants.map(v => ({
                        "@type": "Offer",
                        "name": `${selectedSeoProduct.name} - ${v.title}`,
                        "price": v.price.toFixed(2),
                        "priceCurrency": "BDT",
                        "availability": v.stock > 0 ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
                        "url": `https://shuddhobazar.com/product/${selectedSeoProduct.slug}`,
                        "sku": `${selectedSeoProduct.sku}-${v.title.toLowerCase().replace(/[^a-z0-9]+/g, '-')}`
                      })) : [{
                        "@type": "Offer",
                        "price": (selectedSeoProduct.discount_price ?? selectedSeoProduct.regular_price).toFixed(2),
                        "priceCurrency": "BDT",
                        "availability": "https://schema.org/InStock",
                        "url": `https://shuddhobazar.com/product/${selectedSeoProduct.slug}`
                      }]
                    }, null, 2)}

                    {activeSchemaType === 'organization' && JSON.stringify({
                      "@context": "https://schema.org",
                      "@type": "Organization",
                      "name": seoSettings.organization_name,
                      "url": "https://shuddhobazar.com",
                      "contactPoint": {
                        "@type": "ContactPoint",
                        "telephone": seoSettings.support_phone,
                        "email": seoSettings.support_email,
                        "contactType": "Customer Service",
                        "areaServed": "BD"
                      },
                      "sameAs": [
                        seoSettings.facebook_page_url,
                        seoSettings.instagram_url,
                        seoSettings.youtube_url
                      ]
                    }, null, 2)}

                    {activeSchemaType === 'breadcrumbs' && JSON.stringify({
                      "@context": "https://schema.org",
                      "@type": "BreadcrumbList",
                      "itemListElement": [
                        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://shuddhobazar.com" },
                        { "@type": "ListItem", "position": 2, "name": selectedSeoProduct.category, "item": `https://shuddhobazar.com/category/${selectedSeoProduct.category.toLowerCase().replace(/[^a-z0-9]+/g, '-')}` },
                        { "@type": "ListItem", "position": 3, "name": selectedSeoProduct.name, "item": `https://shuddhobazar.com/product/${selectedSeoProduct.slug}` }
                      ]
                    }, null, 2)}

                    {activeSchemaType === 'website' && JSON.stringify({
                      "@context": "https://schema.org",
                      "@type": "WebSite",
                      "name": seoSettings.site_name,
                      "url": "https://shuddhobazar.com",
                      "potentialAction": {
                        "@type": "SearchAction",
                        "target": "https://shuddhobazar.com/search?q={search_term_string}",
                        "query-input": "required name=search_term_string"
                      }
                    }, null, 2)}

                    {activeSchemaType === 'category' && JSON.stringify({
                      "@context": "https://schema.org",
                      "@type": "ItemList",
                      "name": "Mustard Oil (সরিষার তেল)",
                      "itemListElement": products.filter(p => p.category.includes('Mustard')).map((p, idx) => ({
                        "@type": "ListItem",
                        "position": idx + 1,
                        "url": `https://shuddhobazar.com/product/${p.slug}`,
                        "name": p.name
                      }))
                    }, null, 2)}
                  </pre>
                </div>
              </div>
            )}

            {/* SUB-VIEW 3: XML SITEMAP */}
            {seoSuiteTab === 'sitemap' && (
              <div className="space-y-4">
                <div className="flex flex-wrap items-center justify-between gap-3 bg-slate-950 border border-slate-800 p-4 rounded-xl">
                  <div>
                    <h3 className="text-sm font-bold text-white flex items-center gap-2">
                      <span>/sitemap.xml (Google Image Sitemap Extension Enabled)</span>
                    </h3>
                    <p className="text-xs text-slate-400">Dynamically generated from MySQL; excludes draft/inactive items; includes product image pointers</p>
                  </div>

                  <div className="flex items-center gap-2 text-xs">
                    {(['all', 'products', 'categories', 'brands'] as const).map(f => (
                      <button
                        key={f}
                        onClick={() => setSitemapFilter(f)}
                        className={`px-3 py-1 rounded capitalize font-medium transition-all ${
                          sitemapFilter === f ? 'bg-emerald-600 text-white font-semibold' : 'text-slate-400 hover:text-white bg-slate-900'
                        }`}
                      >
                        {f}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5">
                  <pre className="font-mono text-xs text-emerald-300 bg-slate-900 p-4 rounded-xl overflow-x-auto leading-relaxed border border-slate-800 max-h-[460px]">
{`<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

  <!-- Homepage -->
  <url>
    <loc>https://shuddhobazar.com/</loc>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
  </url>
`}
{(sitemapFilter === 'all' || sitemapFilter === 'categories') && categoriesList.map(cat => `  <!-- Category -->
  <url>
    <loc>https://shuddhobazar.com/category/${cat.slug}</loc>
    <lastmod>${new Date().toISOString().slice(0, 10)}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
`).join('')}

{(sitemapFilter === 'all' || sitemapFilter === 'brands') && brandsList.map(b => `  <!-- Brand -->
  <url>
    <loc>https://shuddhobazar.com/brand/${b.slug}</loc>
    <lastmod>${new Date().toISOString().slice(0, 10)}</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.7</priority>
  </url>
`).join('')}

{(sitemapFilter === 'all' || sitemapFilter === 'products') && products.map(p => `  <!-- Active Product with Google Image -->
  <url>
    <loc>https://shuddhobazar.com/product/${p.slug}</loc>
    <lastmod>${new Date().toISOString().slice(0, 10)}</lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
    <image:image>
      <image:loc>https://shuddhobazar.com/uploads/products/${p.slug}-thumb.webp</image:loc>
      <image:title>${p.name.replace(/&/g, '&amp;')}</image:title>
    </image:image>
  </url>
`).join('')}
{`</urlset>`}
                  </pre>
                </div>
              </div>
            )}

            {/* SUB-VIEW 4: ROBOTS.TXT & CRAWLER TEST */}
            {seoSuiteTab === 'robots' && (
              <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5 space-y-3">
                  <div className="flex items-center justify-between border-b border-slate-800 pb-2">
                    <h3 className="text-sm font-bold text-white">Dynamic /robots.txt</h3>
                    <span className="text-[11px] font-mono text-emerald-400">Content-Type: text/plain</span>
                  </div>

                  <pre className="font-mono text-xs text-emerald-300 bg-slate-900 p-4 rounded-xl leading-relaxed border border-slate-800">
{`User-agent: *
Allow: /

# Disallow Private & Admin Directories
Disallow: /admin/
Disallow: /storage/
Disallow: /config/
Disallow: /app/
Disallow: /api/

# Explicitly Allow Public Assets & Catalogs
Allow: /assets/
Allow: /uploads/
Allow: /product/
Allow: /category/
Allow: /brand/

# Sitemap Pointer
Sitemap: https://shuddhobazar.com/sitemap.xml`}
                  </pre>
                </div>

                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5 space-y-4">
                  <div>
                    <h3 className="text-sm font-bold text-white">Crawler Access Tester</h3>
                    <p className="text-xs text-slate-400">Simulate how Googlebot, Bingbot, and other search engines evaluate paths</p>
                  </div>

                  <div className="space-y-3 text-xs">
                    <div>
                      <label className="block text-slate-400 font-semibold mb-1">Test Path:</label>
                      <input
                        type="text"
                        value={robotsTestUrl}
                        onChange={e => setRobotsTestUrl(e.target.value)}
                        className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono text-xs focus:outline-none focus:border-emerald-500"
                      />
                    </div>

                    <div className="flex flex-wrap gap-2 text-[11px]">
                      {['/product/pure-ghani-mustard-oil', '/category/mustard-oil', '/admin/products', '/storage/logs', '/api/health'].map(url => (
                        <button
                          key={url}
                          onClick={() => setRobotsTestUrl(url)}
                          className="px-2 py-1 rounded bg-slate-900 border border-slate-800 text-slate-400 hover:text-emerald-400 font-mono"
                        >
                          {url}
                        </button>
                      ))}
                    </div>

                    {/* Simulation Result */}
                    {(() => {
                      const isDisallowed = robotsTestUrl.startsWith('/admin') || robotsTestUrl.startsWith('/storage') || robotsTestUrl.startsWith('/config') || robotsTestUrl.startsWith('/app') || robotsTestUrl.startsWith('/api');
                      return (
                        <div className={`p-4 rounded-xl border text-xs ${isDisallowed ? 'bg-red-950/40 border-red-800/60 text-red-300' : 'bg-emerald-950/40 border-emerald-800/60 text-emerald-300'}`}>
                          <div className="font-bold flex items-center gap-2 mb-1">
                            {isDisallowed ? <AlertTriangle className="w-4 h-4 text-red-400" /> : <CheckCircle2 className="w-4 h-4 text-emerald-400" />}
                            <span>Result: {isDisallowed ? 'DISALLOWED (Blocked from Google Indexing)' : 'ALLOWED (Googlebot Allowed to Crawl & Index)'}</span>
                          </div>
                          <p className="text-[11px] opacity-80">
                            {isDisallowed 
                              ? 'This internal path matches a Disallow directive to prevent admin and private data leakage.' 
                              : 'This public path is crawlable and indexed with clean canonical tags.'}
                          </p>
                        </div>
                      );
                    })()}
                  </div>
                </div>
              </div>
            )}

            {/* SUB-VIEW 5: SOCIAL SHARE CARDS */}
            {seoSuiteTab === 'social' && (
              <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {/* Facebook / WhatsApp Card */}
                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5 space-y-3">
                  <div className="flex items-center justify-between border-b border-slate-800 pb-2">
                    <h3 className="text-sm font-bold text-white flex items-center gap-2">
                      <Share2 className="w-4 h-4 text-blue-400" />
                      Open Graph Card (WhatsApp &amp; Facebook)
                    </h3>
                    <span className="text-[10px] text-slate-500 font-mono">og:type: product</span>
                  </div>

                  <div className="bg-slate-900 rounded-xl overflow-hidden border border-slate-800">
                    <div className="h-44 bg-gradient-to-r from-emerald-900 to-green-950 flex items-center justify-center text-emerald-300 text-sm font-semibold p-4 text-center">
                      [1200 x 630 WebP High-Resolution Product Photo: {selectedSeoProduct.name}]
                    </div>
                    <div className="p-4 space-y-1">
                      <div className="text-[10px] uppercase font-mono text-emerald-400 font-semibold tracking-wider">
                        shuddhobazar.com
                      </div>
                      <h4 className="text-sm font-bold text-white leading-tight">
                        {selectedSeoProduct.name} - Shuddho Farm Fresh
                      </h4>
                      <p className="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                        Buy 100% pure {selectedSeoProduct.name} with certified purity. Fast Cash on Delivery across Bangladesh.
                      </p>
                    </div>
                  </div>
                </div>

                {/* Twitter / X Card */}
                <div className="bg-slate-950 border border-slate-800 rounded-2xl p-5 space-y-3">
                  <div className="flex items-center justify-between border-b border-slate-800 pb-2">
                    <h3 className="text-sm font-bold text-white flex items-center gap-2">
                      <Share2 className="w-4 h-4 text-slate-300" />
                      Twitter / X Large Image Card
                    </h3>
                    <span className="text-[10px] text-slate-500 font-mono">twitter:card: summary_large_image</span>
                  </div>

                  <div className="bg-slate-900 rounded-xl overflow-hidden border border-slate-800">
                    <div className="h-44 bg-gradient-to-r from-emerald-950 to-slate-900 flex items-center justify-center text-slate-300 text-sm font-semibold p-4 text-center">
                      [X / Twitter Optimized Share Image: {selectedSeoProduct.name}]
                    </div>
                    <div className="p-4 space-y-1">
                      <div className="text-[10px] text-slate-500 font-mono">
                        shuddhobazar.com
                      </div>
                      <h4 className="text-sm font-bold text-white leading-tight">
                        {selectedSeoProduct.name} | {seoSettings.site_name}
                      </h4>
                      <p className="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                        Authentic food products with guaranteed purity. Order online with Cash on Delivery.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            )}

            {/* SUB-VIEW 6: CANONICAL RESOLVER */}
            {seoSuiteTab === 'canonical' && (
              <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
                <div>
                  <h3 className="text-sm font-bold text-white flex items-center gap-2">
                    <ExternalLink className="w-4 h-4 text-emerald-400" />
                    Canonical URL Query Cleaner &amp; Stripper
                  </h3>
                  <p className="text-xs text-slate-400">
                    Search engines penalize duplicate URLs created by Facebook tracking (fbclid), Google Ads (gclid), UTM campaign parameters, and sort/filter states. The SEO service automatically resolves and emits query-clean canonical URLs.
                  </p>
                </div>

                <div className="space-y-3 text-xs">
                  <div>
                    <label className="block text-slate-400 font-semibold mb-1">Test Dirty Inbound URL (with tracking / queries):</label>
                    <input
                      type="text"
                      value={canonicalInputUrl}
                      onChange={e => setCanonicalInputUrl(e.target.value)}
                      className="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-white font-mono text-xs focus:outline-none focus:border-emerald-500"
                    />
                  </div>

                  {/* Clean Result */}
                  <div className="p-4 rounded-xl bg-slate-900 border border-slate-800 space-y-2">
                    <div className="text-slate-400 font-semibold">Resolved Canonical Output:</div>
                    <div className="flex items-center gap-2 font-mono text-emerald-400 text-xs bg-slate-950 p-2.5 rounded-lg border border-emerald-900/60">
                      <CheckCircle2 className="w-4 h-4 shrink-0 text-emerald-400" />
                      <span>{canonicalInputUrl.split('?')[0].split('#')[0]}</span>
                    </div>
                    <p className="text-[11px] text-slate-400">
                      Generated tag: <code className="text-emerald-300 font-mono">&lt;link rel="canonical" href="{canonicalInputUrl.split('?')[0].split('#')[0]}"&gt;</code>
                    </p>
                  </div>
                </div>
              </div>
            )}
          </div>
        )}

        {/* CATALOG SYSTEM OVERVIEW TAB */}
        {activeTab === 'catalog' && (
          <div className="space-y-6">
            <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6">
              <h2 className="text-lg font-bold text-white mb-2 flex items-center gap-2">
                <Package className="w-5 h-5 text-emerald-400" />
                Phase 3: Product, Category &amp; Brand Management Architecture
              </h2>
              <p className="text-slate-300 text-sm leading-relaxed mb-6">
                Engineered specifically for Bangladeshi organic grocery and food items (Mustard Oil, Sundarban Honey, Pabna Cow Ghee, Dates, and Spices) with zero reliance on heavy npm dependencies in production.
              </p>

              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div className="bg-slate-900 border border-slate-800 p-4 rounded-xl">
                  <div className="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center mb-3">
                    <Sliders className="w-4 h-4" />
                  </div>
                  <h3 className="font-semibold text-white text-sm mb-1">Packaging Variations</h3>
                  <p className="text-xs text-slate-400 leading-relaxed">
                    Dedicated `product_variants` table handling size tiers (500ml, 1L, 2L, 5L, 250g, 1kg) with individual prices, SKUs, and stock tracking.
                  </p>
                </div>

                <div className="bg-slate-900 border border-slate-800 p-4 rounded-xl">
                  <div className="w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center mb-3">
                    <ImageIcon className="w-4 h-4" />
                  </div>
                  <h3 className="font-semibold text-white text-sm mb-1">Hardened Image Processing</h3>
                  <p className="text-xs text-slate-400 leading-relaxed">
                    MIME inspection with `finfo`, binary header check with `getimagesize()`, GD-based WebP optimization, and path traversal defense in `ImageUploader.php`.
                  </p>
                </div>

                <div className="bg-slate-900 border border-slate-800 p-4 rounded-xl">
                  <div className="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center mb-3">
                    <Tag className="w-4 h-4" />
                  </div>
                  <h3 className="font-semibold text-white text-sm mb-1">Taxonomy &amp; Branding</h3>
                  <p className="text-xs text-slate-400 leading-relaxed">
                    Hierarchical category management and verified producer brands linking products directly to authentic Bangladeshi rural producers.
                  </p>
                </div>
              </div>
            </div>

            {/* PHP MVC Implementation Checklist */}
            <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6">
              <h3 className="text-sm font-bold text-white mb-4">Phase 3 Implementation Matrix</h3>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                {[
                  { file: 'app/Models/Product.php', desc: 'Product master model with pagination, filtering, unique slugs & automated SKU generation' },
                  { file: 'app/Models/ProductVariant.php', desc: 'Packaging variations model with bulk sync and individual price/stock control' },
                  { file: 'app/Models/ProductImage.php', desc: 'Product gallery and thumbnail management with physical file cleanup' },
                  { file: 'app/Models/Category.php', desc: 'Category model with parent-child support and product count calculations' },
                  { file: 'app/Models/Brand.php', desc: 'Producer brands model with slug generation and status toggling' },
                  { file: 'app/Controllers/Admin/ProductController.php', desc: 'Full CRUD with multi-filter search, stock updater, and variant sync' },
                  { file: 'app/Controllers/Admin/CategoryController.php', desc: 'Category CRUD with image banner processing and validation' },
                  { file: 'app/Controllers/Admin/BrandController.php', desc: 'Brand CRUD with logo management and website linking' },
                  { file: 'app/Services/ImageUploader.php', desc: 'Hardened image security with WebP conversion and path traversal prevention' },
                  { file: 'admin/views/products/', desc: 'Responsive server-side rendered blade-like PHP templates for product catalog' },
                ].map((item, idx) => (
                  <div key={idx} className="flex items-start gap-2.5 p-3 rounded-lg bg-slate-900/60 border border-slate-800">
                    <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" />
                    <div>
                      <code className="text-emerald-300 font-mono font-semibold">{item.file}</code>
                      <p className="text-slate-400 mt-0.5">{item.desc}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}

        {/* SCHEMA TAB */}
        {activeTab === 'schema' && (
          <div className="space-y-6">
            <div className="flex flex-col md:flex-row gap-6">
              <div className="w-full md:w-64 space-y-1">
                <div className="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 px-1">
                  Catalog Tables
                </div>
                {SCHEMA_TABLES.map(table => (
                  <button
                    key={table.name}
                    onClick={() => setSelectedTable(table.name)}
                    className={`w-full text-left px-3 py-2 rounded-lg text-xs font-mono transition-all flex items-center justify-between ${
                      selectedTable === table.name
                        ? 'bg-emerald-600 text-white font-semibold shadow-md'
                        : 'text-slate-400 hover:bg-slate-800 hover:text-white'
                    }`}
                  >
                    <span>{table.name}</span>
                    <span className="text-[10px] opacity-75 font-sans">{table.category}</span>
                  </button>
                ))}
              </div>

              <div className="flex-1 bg-slate-950 border border-slate-800 rounded-2xl p-6">
                <div className="flex items-center justify-between pb-4 border-b border-slate-800 mb-4">
                  <div>
                    <h3 className="text-base font-bold text-white font-mono">{currentTable.name}</h3>
                    <p className="text-xs text-slate-400 mt-0.5">{currentTable.description}</p>
                  </div>
                  <span className="px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-950 text-emerald-300 border border-emerald-800">
                    {currentTable.category}
                  </span>
                </div>

                <div className="overflow-x-auto">
                  <table className="w-full text-left text-xs">
                    <thead>
                      <tr className="border-b border-slate-800 text-slate-400">
                        <th className="pb-2 font-semibold">Column</th>
                        <th className="pb-2 font-semibold">Type</th>
                        <th className="pb-2 font-semibold">Key</th>
                        <th className="pb-2 font-semibold">Attributes</th>
                      </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-800/60 font-mono">
                      {currentTable.columns.map(col => (
                        <tr key={col.name}>
                          <td className="py-2.5 text-emerald-400">{col.name}</td>
                          <td className="py-2.5 text-slate-300">{col.type}</td>
                          <td className="py-2.5">
                            {col.key && (
                              <span className={`px-1.5 py-0.5 rounded text-[10px] font-bold ${
                                col.key === 'PK' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' :
                                col.key === 'UNIQUE' ? 'bg-blue-500/20 text-blue-300 border border-blue-500/30' :
                                'bg-purple-500/20 text-purple-300 border border-purple-500/30'
                              }`}>
                                {col.key}
                              </span>
                            )}
                          </td>
                          <td className="py-2.5 text-slate-500 text-[11px]">{col.extra || '-'}</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* ARCHITECTURE TAB */}
        {activeTab === 'architecture' && (
          <div className="space-y-6">
            <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6">
              <h2 className="text-base font-bold text-white mb-4 flex items-center gap-2">
                <FolderTree className="w-4 h-4 text-emerald-400" />
                Phase 3 Project Directory Layout
              </h2>
              <pre className="text-xs font-mono text-emerald-300 bg-slate-900 p-4 rounded-xl overflow-x-auto leading-relaxed border border-slate-800">
{`shuddho-bazar/
├── .htaccess                 # Hostinger clean URLs & security headers
├── database.sql              # MySQL schema & seeds for categories, brands, products
├── index.php                 # Front controller & Phase 1/2/3 route dispatcher
├── config/
│   ├── config.php            # App & Hostinger cPanel MySQL credentials
│   └── database.php          # PDO Singleton connection factory
├── app/
│   ├── bootstrap.php         # PSR-4 autoloader & secure sessions
│   ├── Helpers/
│   │   └── functions.php     # e(), slugify(), format_price(), csrf_token(), redirect()
│   ├── Middleware/
│   │   ├── CsrfMiddleware.php
│   │   └── AdminAuthMiddleware.php
│   ├── Models/
│   │   ├── Product.php       # [NEW] Multi-filter search, SKU generator, slug engine
│   │   ├── ProductVariant.php# [NEW] Multi-size packaging variations (500ml, 1L, etc.)
│   │   ├── ProductImage.php  # [NEW] Gallery & thumbnail pointers with physical unlink
│   │   ├── Category.php      # [NEW] Pure food categories with product counts
│   │   └── Brand.php         # [NEW] Producer brands & origin stories
│   ├── Controllers/Admin/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php  # [NEW] Catalog CRUD & stock updater
│   │   ├── CategoryController.php # [NEW] Category CRUD & status toggler
│   │   └── BrandController.php    # [NEW] Brand CRUD & logo management
│   └── Services/
│       ├── AuthService.php   # Password verify & rate limiting
│       ├── ImageUploader.php # [NEW] Hardened MIME inspection & WebP optimizer
│       └── Router.php        # Fast regular-expression router with dynamic {id}
├── admin/views/
│   ├── layouts/
│   │   ├── header.php
│   │   ├── sidebar.php       # [UPDATED] Unlocked Products, Categories, Brands links
│   │   └── footer.php
│   ├── auth/login.php
│   ├── dashboard.php
│   ├── products/             # [NEW] index.php, create.php, edit.php
│   ├── categories/           # [NEW] index.php, create.php, edit.php
│   └── brands/               # [NEW] index.php, create.php, edit.php
└── uploads/
    ├── .htaccess             # Block script execution in uploads
    ├── products/
    ├── categories/
    └── brands/`}
              </pre>
            </div>
          </div>
        )}

        {/* DEPLOYMENT GUIDE */}
        {activeTab === 'deployment' && (
          <div className="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h2 className="text-base font-bold text-white flex items-center gap-2">
              <Server className="w-4 h-4 text-emerald-400" />
              Deploying Phase 3 on Hostinger Shared Hosting
            </h2>
            <ol className="list-decimal list-inside space-y-2 text-xs text-slate-300 leading-relaxed">
              <li>Upload all files into <code className="text-emerald-300">public_html/</code> via File Manager or Git.</li>
              <li>Log in to Hostinger hPanel and open <strong>MySQL Databases</strong>.</li>
              <li>Import <code className="text-emerald-300">database.sql</code> via phpMyAdmin to create the updated schema and food seeds.</li>
              <li>Open <code className="text-emerald-300">config/config.php</code> and insert your database credentials:
                <pre className="mt-1 bg-slate-900 p-2.5 rounded font-mono text-emerald-400 text-[11px]">
                  {'\'db\' => [\n  \'host\' => \'localhost\',\n  \'database\' => \'u123456789_shuddho\',\n  \'username\' => \'u123456789_user\',\n  \'password\' => \'YourStrongPassword#2026\'\n]'}
                </pre>
              </li>
              <li>Ensure the <code className="text-emerald-300">uploads/</code> directory has write permissions (chmod 755 or 775).</li>
              <li>Navigate to <code className="text-emerald-300">yourdomain.com/admin/login</code> and sign in with:
                <div className="mt-1 font-mono text-amber-300 bg-slate-900 p-2 rounded">
                  Email: admin@shuddhobazar.com<br />
                  Password: AdminPassword#2026
                </div>
              </li>
            </ol>
          </div>
        )}
      </main>

      {/* Footer */}
      <footer className="border-t border-slate-800 bg-slate-950 py-4 px-6 text-center text-xs text-slate-500">
        Shuddho Pure Bangladeshi Food E-Commerce &bull; Phase 5 Complete &bull; Mobile-First Customer Storefront, Product Filtering, Live Search &amp; Galleries Operational &bull; Awaiting Phase 6 Instruction
      </footer>
    </div>
  );
}
