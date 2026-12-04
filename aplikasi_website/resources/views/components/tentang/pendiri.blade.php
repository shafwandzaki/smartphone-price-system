@php
    $founders = [
        [
            'nama' => 'Muhamad Shafwan Dzaki',
            'role' => 'Machine Learning Engineer',
            'foto' => asset('images/founders/shafwan.jpg'),
            'keahlian' => [
                'Random Forest Regression',
                'Product Manager',
                'Frontend Development',
                'DevOps Engineer',
                'Data Scientist',
                'API Engineer',
                'UI/UX Design',
            ],
            'linkedin' => '#',
            'github' => '#',
            'instagram' => '#',
        ],
        [
            'nama' => 'Naufal Makhlufi Hernanto',
            'role' => 'Deep Learning Engineer',
            'foto' => asset('images/founders/naufal.jpg'),
            'keahlian' => [
                'Convolutional Neural Network',
                'Database',
                'Backend Development',
                'Data Engineer',
                'Data Scientist',
                'Data Analyst',
            ],
            'linkedin' => '#',
            'github' => '#',
            'instagram' => '#',
        ],
        [
            'nama' => 'Muhammad Daffa Aravi',
            'role' => 'Intelligent Systems Engineer',
            'foto' => asset('images/founders/daffa.jpg'),
            'keahlian' => [
                'Fuzzy Mamdani',
                'QA Engineer',
                'Data Engineer',
                'Data Scientist',
                'Data Analyst',
                'Technical Documentation',
            ],
            'linkedin' => '#',
            'github' => '#',
            'instagram' => '#',
        ],
    ];
@endphp

<section class="bg-[#080f1e] py-20">
    <div class="mx-auto max-w-5xl px-6">
        <div class="max-w-xl">
            <span class="inline-block rounded-md border border-sky-500/30 bg-sky-500/10 px-3 py-1 text-[11px] font-semibold tracking-wider text-sky-400 uppercase">
                Profil Pendiri
            </span>
            <h2 class="mt-3 text-2xl font-bold text-white sm:text-3xl">Arsitek di Balik Presisi Algoritma</h2>
            <p class="mt-2 text-xs leading-relaxed text-slate-400 sm:text-sm">
                Tim multidisiplin yang berdedikasi di bidang Rekayasa Perangkat Lunak dan Kecerdasan Artifisial.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($founders as $founder)
                <x-tentang.card-pendiri
                    :nama="$founder['nama']"
                    :role="$founder['role']"
                    :foto="$founder['foto']"
                    :keahlian="$founder['keahlian']"
                    :linkedin="$founder['linkedin']"
                    :github="$founder['github']"
                    :instagram="$founder['instagram']"
                />
            @endforeach
        </div>
    </div>
</section>