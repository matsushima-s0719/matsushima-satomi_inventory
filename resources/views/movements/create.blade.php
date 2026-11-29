@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">入庫・出庫 登録</h2>
    <a href="{{ route('movements.index') }}" class="btn btn-outline-secondary btn-sm">← 履歴一覧へ戻る</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('movements.store') }}" method="POST">
            @csrf

            {{-- 対象商品 --}}
            <div class="mb-3">
                <label for="item_id" class="form-label">対象商品 <span class="text-danger">*</span></label>
                <select name="item_id" id="item_id" class="form-select @error('item_id') is-invalid @enderror" required>
                    <option value="">商品を選択してください</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}"
                            {{ old('item_id', $selectedItemId) == $item->id ? 'selected' : '' }}>
                            [{{ $item->item_code }}] {{ $item->name }}（現在庫: {{ number_format($item->stock) }}）
                        </option>
                    @endforeach
                </select>
                @error('item_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- 種別（入庫 / 出庫） --}}
            <div class="mb-3">
                <label class="form-label d-block">種別 <span class="text-danger">*</span></label>
                @php
                    $currentType = old('type', $selectedType ?? 'in');
                @endphp
                <div class="form-check form-check-inline">
                    <input class="form-check-input @error('type') is-invalid @enderror"
                        type="radio" name="type" id="type_in" value="in"
                        {{ $currentType === 'in' ? 'checked' : '' }}>
                    <label class="form-check-label" for="type_in">
                        <span class="badge bg-primary">入庫</span>（在庫を増やす）
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input @error('type') is-invalid @enderror"
                        type="radio" name="type" id="type_out" value="out"
                        {{ $currentType === 'out' ? 'checked' : '' }}>
                    <label class="form-check-label" for="type_out">
                        <span class="badge bg-warning text-dark">出庫</span>（在庫を減らす）
                    </label>
                </div>
                @error('type')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- 数量 --}}
            <div class="mb-3">
                <label for="quantity" class="form-label">数量 <span class="text-danger">*</span></label>
                <input type="number" name="quantity" id="quantity" min="1"
                    class="form-control @error('quantity') is-invalid @enderror"
                    value="{{ old('quantity', 1) }}" required>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- 備考 --}}
            <div class="mb-4">
                <label for="note" class="form-label">備考</label>
                <input type="text" name="note" id="note" maxlength="255"
                    class="form-control @error('note') is-invalid @enderror"
                    value="{{ old('note') }}" placeholder="例：定期仕入れ、店舗出荷など（任意）">
                @error('note')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('movements.index') }}" class="btn btn-outline-secondary">キャンセル</a>
                <button type="submit" class="btn btn-primary">登録する</button>
            </div>
        </form>
    </div>
</div>
@endsection