import React, { useMemo } from 'react';
import { Home, ShoppingBag, Grid, Search, ShoppingCart } from 'lucide-react';

interface MobileBottomNavProps {
  currentPath: string;
  cartCount: number;
  onNavigate: (path: string) => void;
}

export const MobileBottomNav: React.FC<MobileBottomNavProps> = ({ currentPath, cartCount, onNavigate }) => {
  const navItems = [
    { name: 'Home', label: 'হোম', path: '/', icon: Home },
    { name: 'Shop', label: 'শপ', path: '/shop', icon: ShoppingBag },
    { name: 'Categories', label: 'ক্যাটাগরি', path: '/categories', icon: Grid },
    { name: 'Search', label: 'সার্চ', path: '/search', icon: Search },
    { name: 'Cart', label: 'কার্ট', path: '/cart', icon: ShoppingCart },
  ];

  return (
    <nav
      className="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-slate-200 md:hidden flex justify-around items-center h-[calc(60px+env(safe-area-inset-bottom))]"
      aria-label="মোবাইল নেভিগেশন"
      style={{ paddingBottom: 'env(safe-area-inset-bottom)' }}
    >
      {navItems.map((item) => {
        const isActive = currentPath === item.path || (item.path !== '/' && currentPath.startsWith(item.path));
        const Icon = item.icon;
        
        return (
          <button
            key={item.name}
            onClick={() => onNavigate(item.path)}
            className={`flex flex-col items-center justify-center flex-1 h-full gap-1 transition-colors ${
              isActive ? 'text-emerald-700' : 'text-slate-500'
            }`}
            aria-label={item.label}
          >
            <div className="relative">
              <Icon className="w-6 h-6" />
              {item.name === 'Cart' && cartCount > 0 && (
                <span className="absolute -top-1 -right-2 bg-red-600 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">
                  {cartCount > 99 ? '99+' : cartCount}
                </span>
              )}
            </div>
            <span className="text-[10px] font-bold">{item.label}</span>
          </button>
        );
      })}
    </nav>
  );
};
