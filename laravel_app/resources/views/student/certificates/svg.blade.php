<svg xmlns="http://www.w3.org/2000/svg" width="1400" height="900" viewBox="0 0 1400 900">
    <rect width="1400" height="900" fill="#f8fafc"/>
    <rect x="35" y="35" width="1330" height="830" rx="32" fill="#ffffff" stroke="#5b5bd6" stroke-width="8"/>
    <text x="700" y="150" text-anchor="middle" font-family="Arial" font-size="52" font-weight="700" fill="#5b5bd6">EduNova</text>
    <text x="700" y="220" text-anchor="middle" font-family="Arial" font-size="28" fill="#64748b">Reconocimiento oficial de finalización</text>
    <text x="700" y="340" text-anchor="middle" font-family="Arial" font-size="30" fill="#0f172a">Se reconoce a</text>
    <text x="700" y="430" text-anchor="middle" font-family="Arial" font-size="58" font-weight="700" fill="#111827">{{ $user->name }}</text>
    <text x="700" y="510" text-anchor="middle" font-family="Arial" font-size="30" fill="#0f172a">por concluir satisfactoriamente el curso</text>
    <text x="700" y="590" text-anchor="middle" font-family="Arial" font-size="44" font-weight="700" fill="#111827">{{ $course->title }}</text>
    <text x="700" y="660" text-anchor="middle" font-family="Arial" font-size="24" fill="#64748b">Código: {{ $certificate->code }}</text>
    <line x1="220" y1="760" x2="560" y2="760" stroke="#94a3b8" stroke-width="2"/>
    <line x1="840" y1="760" x2="1180" y2="760" stroke="#94a3b8" stroke-width="2"/>
    <text x="390" y="795" text-anchor="middle" font-family="Arial" font-size="24" fill="#0f172a">EduNova</text>
    <text x="1010" y="795" text-anchor="middle" font-family="Arial" font-size="24" fill="#0f172a">{{ optional($certificate->issued_at)->format('d/m/Y') }}</text>
</svg>
