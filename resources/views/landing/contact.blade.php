@extends('layouts.landing')

@section('title', 'Kontak SIMBANA')
@section('meta_description', 'Hubungi tim SIMBANA untuk konsultasi node EWS, integrasi ESP8266, demo sistem, dan kolaborasi instansi.')

@section('content')
    <section class="mx-auto max-w-6xl px-4 pb-10 pt-14 sm:px-6 sm:pt-20 lg:px-8">
        <div class="max-w-3xl" data-aos="fade-up">
            <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-slate-950 sm:text-5xl">Mari Terhubung dengan Tim SIMBANA</h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">Diskusikan kebutuhan pemantauan, rencana integrasi node, atau kolaborasi penerapan EWS di organisasi Anda.</p>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-5 px-4 pb-5 sm:px-6 lg:grid-cols-12 lg:px-8">
        <div class="space-y-5 lg:col-span-5" data-aos="fade-up">
            <article class="group relative min-h-[300px] overflow-hidden rounded-3xl border border-slate-200/80 bg-gradient-to-br from-[#294f45] via-[#3d7c6c] to-[#a5c1a8] text-white soft-card-shadow">
                <div class="absolute inset-0 flex items-center justify-center text-white/20" aria-hidden="true"><i class="fa-solid fa-building-columns text-8xl"></i></div>
                <img src="{{ asset('img/simbana_campus_building.jpg') }}" alt="Gedung kampus dan fasilitas yang dapat dipantau dengan SIMBANA" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105" onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-[#17342d]/90 via-[#17342d]/25 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-6 sm:p-7">
                    <h2 class="max-w-sm text-2xl font-extrabold leading-tight">Konsultasi Node EWS &amp; Kolaborasi Instansi</h2>
                    <p class="mt-2 text-sm text-white/80">Ceritakan kebutuhan dan konteks penerapan Anda.</p>
                </div>
            </article>

            <article class="rounded-3xl border border-slate-200/80 bg-white p-6 soft-card-shadow sm:p-7">
                <h2 class="text-lg font-extrabold text-slate-900">Informasi Laboratorium</h2>
                <div class="mt-5 space-y-5">
                    <div class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-50 text-sage-700"><i class="fa-solid fa-location-dot"></i></span>
                        <div><p class="text-xs font-semibold text-slate-500">Lokasi Laboratorium</p><p class="mt-1 text-sm font-semibold leading-6 text-slate-800">Laboratorium IoT Terpadu, Jawa Timur, Indonesia</p></div>
                    </div>
                    <div class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-50 text-sage-700"><i class="fa-regular fa-envelope"></i></span>
                        <div><p class="text-xs font-semibold text-slate-500">Email Dukungan</p><a href="mailto:support@simbana.id" class="mt-1 inline-block text-sm font-semibold text-sage-700 hover:text-sage-800">support@simbana.id</a></div>
                    </div>
                    <div class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sage-50 text-sage-700"><i class="fa-regular fa-clock"></i></span>
                        <div><p class="text-xs font-semibold text-slate-500">Jam Respons Tim</p><p class="mt-1 text-sm font-semibold leading-6 text-slate-800">Senin–Jumat · 08:00–17:00 WIB</p></div>
                    </div>
                </div>
            </article>
        </div>

        <article class="rounded-3xl border border-slate-200/80 bg-white p-5 soft-card-shadow sm:p-8 lg:col-span-7" data-aos="fade-up" data-aos-delay="100">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Kirim Pesan</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Pilih topik untuk mengisi draf pesan, lalu lengkapi detail kebutuhan Anda.</p>

            <div class="mt-5 flex flex-wrap gap-2">
                <button type="button" class="message-template rounded-full border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-sage-300 hover:bg-sage-50 hover:text-sage-700" data-topic="Integrasi ESP8266">+ Integrasi ESP8266</button>
                <button type="button" class="message-template rounded-full border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-sage-300 hover:bg-sage-50 hover:text-sage-700" data-topic="Permintaan Demo">+ Permintaan Demo</button>
                <button type="button" class="message-template rounded-full border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:border-sage-300 hover:bg-sage-50 hover:text-sage-700" data-topic="Multi-Node Tim">+ Multi-Node Tim</button>
            </div>

            <form id="contactForm" class="mt-6 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="contactName" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama</label>
                        <input id="contactName" name="name" type="text" autocomplete="name" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-sage-500 focus:ring-4 focus:ring-sage-50" placeholder="Nama lengkap">
                    </div>
                    <div>
                        <label for="contactEmail" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                        <input id="contactEmail" name="email" type="email" autocomplete="email" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-sage-500 focus:ring-4 focus:ring-sage-50" placeholder="nama@email.com">
                    </div>
                </div>
                <div>
                    <label for="contactOrganization" class="mb-1.5 block text-sm font-semibold text-slate-700">Instansi</label>
                    <input id="contactOrganization" name="organization" type="text" autocomplete="organization" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-sage-500 focus:ring-4 focus:ring-sage-50" placeholder="Nama kampus, gedung, atau instansi">
                </div>
                <div>
                    <label for="contactTopic" class="mb-1.5 block text-sm font-semibold text-slate-700">Topik Kebutuhan</label>
                    <input id="contactTopic" name="topic" type="text" required class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-sage-500 focus:ring-4 focus:ring-sage-50" placeholder="Contoh: integrasi node ESP8266">
                </div>
                <div>
                    <label for="contactMessage" class="mb-1.5 block text-sm font-semibold text-slate-700">Pesan</label>
                    <textarea id="contactMessage" name="message" rows="5" required class="w-full resize-y rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-sage-500 focus:ring-4 focus:ring-sage-50" placeholder="Ceritakan kebutuhan atau pertanyaan Anda..."></textarea>
                </div>
                <button type="submit" class="interactive-cta inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#3d7c6c] px-5 py-3.5 text-sm font-bold text-white hover:bg-[#326659]">Siapkan Pesan <i class="fa-solid fa-paper-plane text-xs"></i></button>
                <p class="text-xs leading-5 text-slate-500">Pesan akan disiapkan di aplikasi email Anda untuk dikirim ke support@simbana.id.</p>
            </form>
        </article>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('contactForm');
            const topicInput = document.getElementById('contactTopic');
            document.querySelectorAll('.message-template').forEach(function (button) {
                button.addEventListener('click', function () {
                    topicInput.value = button.dataset.topic;
                    topicInput.focus();
                });
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!form.reportValidity()) return;

                const formData = new FormData(form);
                const subject = '[SIMBANA] ' + formData.get('topic');
                const body = [
                    'Nama: ' + formData.get('name'),
                    'Email: ' + formData.get('email'),
                    'Instansi: ' + (formData.get('organization') || '-'),
                    '',
                    formData.get('message')
                ].join('\n');
                const mailto = 'mailto:support@simbana.id?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);

                Swal.fire({
                    icon: 'success',
                    title: 'Draf pesan siap',
                    text: 'Aplikasi email Anda akan dibuka agar pesan dapat ditinjau dan dikirim.',
                    confirmButtonText: 'Buka aplikasi email',
                    confirmButtonColor: '#3d7c6c',
                    showCancelButton: true,
                    cancelButtonText: 'Nanti saja',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                    customClass: { popup: 'rounded-3xl', confirmButton: 'rounded-xl', cancelButton: 'rounded-xl' }
                }).then(function (result) {
                    if (result.isConfirmed) window.location.href = mailto;
                });
            });
        });
    </script>
@endpush
