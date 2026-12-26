@php
    $whatsapp = 'https://wa.me/17863022840?text=' . rawurlencode('Hola, quiero eliminar mi cuenta de Trust Country. El correo de mi cuenta es: ');
    $correo = 'trustcountrygroup@gmail.com';
    $asunto = 'mailto:' . $correo . '?subject=' . rawurlencode('Eliminar mi cuenta de Trust Country');
@endphp
<x-pagina-publica titulo="Eliminar cuenta" descripcion="Elimina tu cuenta de la app Trust Country y todos sus datos.">
    <h1>Eliminar tu cuenta de Trust Country</h1>

    @if (session('cuenta_eliminada'))
        <section class="panel listo" role="status">
            <h2>Tu cuenta fue eliminada</h2>
            <p>Borramos tu cuenta y todos sus datos. Si todavía tienes la app en el teléfono, ya puedes desinstalarla.</p>
            <p lang="en">Your account and all its data were deleted.</p>
        </section>
    @else
        @if ($errors->any())
            <div class="panel aviso" role="alert">
                <p><strong>Tu cuenta no se eliminó.</strong> {{ $errors->first() }}</p>
                <p lang="en">Your account was not deleted. Check your email and password, tick the box and try again. After several attempts, wait one minute.</p>
            </div>
        @endif

        <p>Aquí puedes borrar para siempre tu cuenta de la app Trust Country y todos sus datos. No hace falta tener la app instalada.</p>

        <section class="panel" aria-labelledby="formulario">
            <h2 id="formulario">Eliminar mi cuenta ahora</h2>
            <p>Escribe el correo y la contraseña con los que entras a la app. La cuenta se borra en el momento y no se puede recuperar.</p>

            <form method="post" action="{{ route('eliminar-cuenta') }}">
                @csrf
                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" autocomplete="username" required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <p class="error" id="email-error">{{ $message }}</p> @enderror
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password') <p class="error" id="password-error">{{ $message }}</p> @enderror
                </div>
                <div class="campo">
                    <label class="confirmar">
                        <input type="checkbox" name="confirmar" value="1" required>
                        <span>Entiendo que mi cuenta y mis datos se borrarán para siempre.</span>
                    </label>
                    @error('confirmar') <p class="error">{{ $message }}</p> @enderror
                </div>
                <button type="submit">Eliminar mi cuenta</button>
            </form>
        </section>

        <h2>Si no recuerdas tu contraseña</h2>
        <p>Pídenos que la eliminemos nosotros, por <a href="{{ $whatsapp }}">WhatsApp al +1 786 302 2840</a> o por correo a <a href="{{ $asunto }}">{{ $correo }}</a>. Dinos con qué correo te registraste. Comprobaremos que la cuenta es tuya y la borraremos en un máximo de 30 días.</p>

        <h2>También puedes hacerlo desde la app</h2>
        <p>Entra a Perfil, luego a Configuración, y toca «Eliminar cuenta».</p>
    @endif

    <h2>Qué se borra</h2>
    <ul>
        <li>Tu perfil: nombre, correo, contraseña, teléfono, dirección, fecha de nacimiento y foto.</li>
        <li>Tus citas y su historial.</li>
        <li>Tus documentos, reclamos, historial médico, pólizas e identificaciones, con sus archivos.</li>
        <li>Los datos de tu proceso migratorio.</li>
        <li>Tus referidos, tus notificaciones, tus reportes del asistente con IA y las sesiones abiertas en tus teléfonos.</li>
    </ul>

    <h2>Qué puede quedar un tiempo</h2>
    <ul>
        <li>Las copias de seguridad automáticas del servidor pueden conservar tus datos hasta 60 días. Después se borran solas.</li>
        <li>Los registros técnicos del servidor pueden conservar hasta 14 días el número interno de tu cuenta y otros datos técnicos o de un error.</li>
        <li>Los documentos que descargaste siguen en la carpeta Descargas de tu teléfono hasta que tú los borres.</li>
    </ul>

    <section class="ingles" lang="en">
        <h2>In English</h2>
        @unless (session('cuenta_eliminada'))
        <p>Use this page to permanently delete your Trust Country account and all its data. You don’t need the app installed.</p>
        @endunless
        <ul>
            @unless (session('cuenta_eliminada'))
            <li>Enter your account email and password in the form above, tick the box and press the red button. The account is deleted immediately.</li>
            <li>Forgot your password? Ask us on <a href="{{ $whatsapp }}">WhatsApp (+1 786 302 2840)</a> or at <a href="{{ $asunto }}">{{ $correo }}</a>. We will check that the account is yours and delete it within 30 days.</li>
            @endunless
            <li>We delete your profile, appointments, documents, claims, medical history, insurance policies, ID cards, immigration case data, referrals, notifications, AI answer reports and sessions.</li>
            <li>Automatic server backups may keep your data for up to 60 days, and technical logs may keep your internal account number and other technical or error data for up to 14 days. Documents you downloaded stay on your phone until you delete them.</li>
        </ul>
    </section>

<script>
    // Un doble clic enviaría la petición dos veces y la segunda diría que la cuenta no existe.
    const boton = document.querySelector('form button');
    boton?.form.addEventListener('submit', () => { boton.disabled = true; boton.textContent = 'Eliminando…'; });
    window.addEventListener('pageshow', (e) => { if (e.persisted && boton) { boton.disabled = false; boton.textContent = 'Eliminar mi cuenta'; } });
</script>
</x-pagina-publica>
