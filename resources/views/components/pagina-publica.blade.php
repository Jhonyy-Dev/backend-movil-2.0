@props(['titulo', 'descripcion'])
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo }} | Trust Country</title>
    <meta name="description" content="{{ $descripcion }}">
    <link rel="icon" href="{{ asset('img/trust-country.png') }}">
    <style>
        :root { color-scheme: light; --tinta: #1b2333; --suave: #566076; --linea: #d9dfea; --azul: #1f5fd6; --rojo: #b3161b; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6fb; color: var(--tinta); font: 1.0625rem/1.6 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        header, main { max-width: 40rem; margin: 0 auto; padding: 0 1.25rem; }
        header { display: flex; align-items: center; gap: .75rem; padding-top: 1.5rem; font-weight: 600; }
        header img { width: 44px; height: 44px; border-radius: 10px; }
        main { padding-bottom: 4rem; }
        h1 { font-size: clamp(1.75rem, 6vw, 2.25rem); line-height: 1.2; margin: 1.75rem 0 .75rem; text-wrap: balance; }
        h2 { font-size: 1.25rem; line-height: 1.3; margin: 2.5rem 0 .5rem; }
        p { margin: 0 0 1rem; }
        a { color: var(--azul); }
        ul { margin: 0 0 1rem; padding-left: 1.25rem; }
        li + li { margin-top: .25rem; }
        .panel { background: #fff; border: 1px solid var(--linea); border-radius: 14px; padding: 1.5rem; margin-top: 1.5rem; }
        .panel h2 { margin-top: 0; }
        label { display: block; font-weight: 600; margin-bottom: .35rem; }
        input[type=email], input[type=password] { width: 100%; font: inherit; color: inherit; background: #fff; padding: .7rem .85rem; border: 1px solid #8792a8; border-radius: 9px; }
        input[aria-invalid=true] { border-color: var(--rojo); }
        .campo { margin-bottom: 1.1rem; }
        .confirmar { display: flex; gap: .65rem; align-items: flex-start; font-weight: 400; margin: 0; }
        .confirmar input { width: 1.25rem; height: 1.25rem; margin: .2rem 0 0; flex: none; accent-color: var(--rojo); }
        .error { color: var(--rojo); margin: .35rem 0 0; font-size: 1rem; }
        button { width: 100%; font: inherit; font-weight: 600; color: #fff; background: var(--rojo); border: 0; border-radius: 9px; padding: .85rem 1rem; cursor: pointer; }
        button:hover { background: #8f1115; }
        button:disabled { opacity: .65; cursor: progress; }
        :focus-visible { outline: 3px solid var(--azul); outline-offset: 2px; }
        .listo { border-color: #2c7a4b; }
        .aviso { border-color: var(--rojo); margin-bottom: 1.5rem; }
        .aviso p:last-child, .listo p:last-child { margin-bottom: 0; }
        table { width: 100%; border-collapse: collapse; margin: 0 0 1rem; }
        th, td { text-align: left; vertical-align: top; padding: .65rem .75rem .65rem 0; border-bottom: 1px solid var(--linea); }
        th { font-weight: 600; width: 38%; }
        footer { max-width: 40rem; margin: 0 auto; padding: 0 1.25rem 3rem; color: var(--suave); }
        .ingles { border-top: 1px solid var(--linea); margin-top: 3rem; }
    </style>
</head>
<body>
<header>
    <img src="{{ asset('img/trust-country.png') }}" alt="" width="44" height="44">
    <span>Trust Country</span>
</header>
<main>
    {{ $slot }}
</main>
<footer>
    <a href="{{ route('politica-de-privacidad') }}">Política de privacidad</a> ·
    <a href="{{ route('eliminar-cuenta') }}">Eliminar cuenta</a>
</footer>
</body>
</html>
