@extends('products.app')

@section('content')
<div style="max-width: 750px; margin: 20px auto; padding: 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; border-bottom: 1px solid var(--glass-border); padding-bottom: 20px;">
        <div>
            <h2 style="margin: 0; font-size: 28px; letter-spacing: -1px;">Edit Product Details</h2>
            <p style="color: var(--text-dim); margin-top: 5px; font-size: 14px;">Modify existing stock information in the system.</p>
        </div>
        <span style="font-size: 12px; color: var(--accent-color); background: rgba(245, 158, 11, 0.1); padding: 8px 16px; border-radius: 20px; border: 1px solid var(--accent-color); font-weight: 700;">
            ID: #{{ $product->id }}
        </span>
    </div>

    @if($errors->any())
        <div style="margin-bottom: 30px; padding: 20px; background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; border-radius: 16px; color: #ef4444; font-size: 14px;">
            <strong style="display: block; margin-bottom: 5px;">Update Failed:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 25px;">
        @csrf
        @method('PUT') 
        
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <label style="color: var(--text-dim); font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Product Name</label>
            <input type="text" name="productname" value="{{ $product->productname }}" required
                   style="width: 100%; box-sizing: border-box; padding: 18px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); border-radius: 14px; color: white; font-size: 16px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <label style="color: var(--text-dim); font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Unit Price (PHP)</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" required
                       style="width: 100%; box-sizing: border-box; padding: 18px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); border-radius: 14px; color: white; font-size: 16px;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <label style="color: var(--text-dim); font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Stock Quantity</label>
                <input type="number" name="quantity" value="{{ $product->quantity }}" required
                       style="width: 100%; box-sizing: border-box; padding: 18px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); border-radius: 14px; color: white; font-size: 16px;">
            </div>
        </div>

        <div style="margin-top: 20px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
            <button type="submit" class="btn-primary" 
                    style="width: 100%; border: none; cursor: pointer; padding: 20px; justify-content: center; font-size: 16px; font-weight: 700; border-radius: 16px;">
                Update Product Information
            </button>
            
            <a href="{{ route('products.index') }}" 
               style="color: var(--text-dim); text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.3s;"
               onmouseover="this.style.color='var(--accent-color)'" onmouseout="this.style.color='var(--text-dim)'">
                ← Cancel and Return to Inventory
            </a>
        </div>
    </form>
</div>
@endsection