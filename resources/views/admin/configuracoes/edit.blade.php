<x-app-layout>
    <div class="container">
        <h1>Configurações</h1>

        @if(session('success'))
            <div style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.configuracoes.update') }}">
            @csrf
            @method('PUT')

            <div>
                <label>URL do Caçapay</label>
                <input type="url" name="cacapay_url" value="{{ old('cacapay_url', $cacapay_url) }}" style="width: 100%;">
                @error('cacapay_url') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <div>
                <label>Token do Caçapay</label>
                <input type="text" name="cacapay_token" value="{{ old('cacapay_token', $cacapay_token) }}" style="width: 100%;">
                @error('cacapay_token') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <div>
                <label>ID do GA4</label>
                <input type="text" name="ga4_id" value="{{ old('ga4_id', $ga4_id) }}" placeholder="G-XXXXXXXXXX" style="width: 100%;">
                @error('ga4_id') <p style="color:red">{{ $message }}</p> @enderror
            </div>

            <button type="submit">Salvar</button>
        </form>
    </div>
</x-app-layout>