
<section class="section guestbook-section" id="guestbook">

    <div class="section-heading">

        <span class="section-heading__eyebrow">GUEST BOOK</span>

        <h2 class="section-heading__title">
            Ucapan & Doa
        </h2>

        <p class="section-heading__description">
            Tuliskan doa dan harapan terbaik Anda
            untuk Diandra.
        </p>

    </div>

    <div class="guestbook-card">

        <form
            action="{{ url('/guest-message') }}"
            method="POST"
            class="guestbook-form"
            id="guestbook-form">

            @csrf

            <div class="form-group">

                <label for="guest_name">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="guest_name"
                    id="guest_name"
                    placeholder="Masukkan nama Anda"
                    value="{{ old('guest_name', $guest_name) }}"
                    maxlength="100"
                    autocomplete="name"
                    required>

                @error('guest_name')
                    <small class="form-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label for="attendance">
                    Konfirmasi Kehadiran
                </label>

                <select
                    name="attendance"
                    id="attendance"
                    required>

                    <option value="">Pilih status kehadiran</option>

                    <option
                        value="hadir"
                        {{ old('attendance') === 'hadir' ? 'selected' : '' }}>
                        Hadir
                    </option>

                    <option
                        value="tidak_hadir"
                        {{ old('attendance') === 'tidak_hadir' ? 'selected' : '' }}>
                        Tidak Hadir
                    </option>

                </select>

                @error('attendance')
                    <small class="form-error">{{ $message }}</small>
                @enderror

            </div>

            <div class="form-group">

                <label for="message">
                    Pesan & Doa
                </label>

                <textarea
                    name="message"
                    id="message"
                    rows="4"
                    maxlength="500"
                    placeholder="Tuliskan doa dan harapan terbaik Anda...">{{ old('message') }}</textarea>

                <div class="form-hint">
                    Maksimal 500 karakter.
                </div>

                @error('message')
                    <small class="form-error">{{ $message }}</small>
                @enderror

            </div>

            <button
                type="submit"
                class="button button--primary button--full"
                id="guestbook-submit">

                <span>✉</span>
                Kirim Ucapan

            </button>

        </form>

    </div>

    {{-- Guest Messages --}}

    <div class="guest-messages">

        <div class="guest-messages__heading">

            <h3>Ucapan dari Tamu</h3>

            <span>{{ $guest_messages->count() }} Pesan</span>

        </div>

        <div class="guest-messages__list">

            @forelse($guest_messages as $guest)

                <article class="guest-message">

                    <div class="guest-message__avatar">
                        {{ strtoupper(substr($guest->guest_name, 0, 1)) }}
                    </div>

                    <div class="guest-message__content">

                        <div class="guest-message__header">

                            <strong>{{ $guest->guest_name }}</strong>

                            <span class="attendance-badge attendance-badge--{{ $guest->attendance }}">
                                {{ $guest->attendance === 'hadir' ? 'Hadir' : 'Tidak Hadir' }}
                            </span>

                        </div>

                        @if($guest->message)

                            <p>{{ $guest->message }}</p>

                        @else

                            <p class="guest-message__empty">
                                Tidak ada pesan tambahan.
                            </p>

                        @endif

                        <small>
                            {{ $guest->created_at->format('d M Y, H:i') }}
                        </small>

                    </div>

                </article>

            @empty

                <div class="guest-messages__empty">

                    <span>✧</span>

                    <p>
                        Belum ada ucapan.
                        Jadilah yang pertama mengirimkan doa.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</section>
