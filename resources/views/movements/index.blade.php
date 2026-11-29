@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">入出庫履歴</h2>
    <a href="{{ route('movements.create') }}" class="btn btn-primary">+ 入庫・出庫を登録</a>
</div>

{{-- 検索・絞り込みフォーム --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('movements.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="item_id" class="form-label small mb-1">商品</label>
                <select name="item_id" id="item_id" class="form-select form-select-sm">
                    <option value="">すべて</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                            [{{ $item->item_code }}] {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="type" class="form-label small mb-1">種別</label>
                <select name="type" id="type" class="form-select form-select-sm">
                    <option value="">すべて</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>入庫</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>出庫</option>
                </select>
            </div>
            <div class="col-md-5 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-sm btn-primary">検索</button>
                <a href="{{ route('movements.index') }}" class="btn btn-sm btn-outline-secondary">クリア</a>
            </div>
        </form>
    </div>
</div>

{{-- 入出庫履歴テーブル --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>日時</th>
                        <th>商品コード</th>
                        <th>商品名</th>
                        <th>種別</th>
                        <th class="text-end">数量</th>
                        <th>担当者</th>
                        <th>備考</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->format('Y/m/d H:i') }}</td>
                            <td>{{ $movement->item->item_code ?? '-' }}</td>
                            <td class="fw-bold">
                                @if ($movement->item)
                                    <a href="{{ route('items.show', $movement->item) }}" class="text-decoration-none">
                                        {{ $movement->item->name }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($movement->type === 'in')
                                    <span class="badge bg-primary">入庫</span>
                                @else
                                    <span class="badge bg-warning text-dark">出庫</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold">
                                {{ $movement->type === 'in' ? '+' : '-' }}{{ number_format($movement->quantity) }}
                            </td>
                            <td>{{ $movement->user->name ?? '-' }}</td>
                            <td class="text-wrap" style="max-width: 260px;">{{ $movement->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">入出庫履歴がありません。</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $movements->links() }}
</div>
@endsection