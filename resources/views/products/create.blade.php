@extends('products.app')

@section('content')
<div style="max-width: 750px; margin: 20px auto; padding: 20px;">
    
    <div style="text-align: center; margin-bottom: 50px;">
        <h2 style="margin: 0; font-size: 32px; letter-spacing: -1px; font-weight: 700;">New Inventory Item</h2>
        <p style="color: var(--text-dim); margin-top: 10px; font-size: 15px;">Register a new product to the central warehouse system.</p>
    </div>

    @if ($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 20px; border-radius: 16px; margin-bottom: 30px; font-size: 14px;">
            <strong style="display: block; margin-bottom: 5px;">Please correct the following errors:</strong>
            @foreach ($errors->all() as $error) <div style="margin-left: 10px;">• {{ $error }}</div> @endforeach
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 25px;">
        @csrf
        
        <div style="display: flex; flex-direction: column; gap: 10px;">
            <label style="color: var(--text-dim); font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Product Name</label>
            <input type="text" name="productname" value="{{ old('productname') }}" required 
                   placeholder="e.g. Industrial Steel Bolts"
                   style="width: 100%; box-sizing: border-box; padding: 18px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); border-radius: 14px; color: white; font-size: 16px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <label style="color: var(--text-dim); font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Unit Price (PHP)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price') }}" required 
                       placeholder="₱ 0.00"
                       style="width: 100%; box-sizing: border-box; padding: 18px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); border-radius: 14px; color: white; font-size: 16px;">
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <label style="color: var(--text-dim); font-size: 12px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;">Initial Quantity</label>
                <input type="number" name="quantity" value="{{ old('quantity') }}" required 
                       placeholder="0"
                       style="width: 100%; box-sizing: border-box; padding: 18px; background: rgba(0,0,0,0.3); border: 1px solid var(--glass-border); border-radius: 14px; color: white; font-size: 16px;">
            </div>
        </div>

        <div style="margin-top: 20px; display: flex; flex-direction: column; align-items: center; gap: 20px;">
            <button type="submit" class="btn-primary" 
                    style="width: 100%; border: none; cursor: pointer; padding: 20px; justify-content: center; font-size: 16px; letter-spacing: 0.5px; border-radius: 16px;">
                Confirm & Save to Inventory
            </button>
            
            <a href="{{ route('products.index') }}" 
               style="color: var(--text-dim); text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.3s;"
               onmouseover="this.style.color='var(--accent-color)'; this.style.textDecoration='underline';" 
               onmouseout="this.style.color='var(--text-dim)'; this.style.textDecoration='none';">
               ← Return to Inventory Dashboard
            </a>
        </div>
    </form>
</div>
@endsection