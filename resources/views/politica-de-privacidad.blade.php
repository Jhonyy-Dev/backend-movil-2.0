@php
    $correo = 'trustcountrygroup@gmail.com';
    $whatsapp = 'https://wa.me/17863022840';
@endphp
<x-pagina-publica titulo="Política de privacidad" descripcion="Qué datos usa la app Trust Country, para qué, con quién se comparten y cómo eliminarlos.">
    <h1>Política de privacidad de Trust Country</h1>
    <p>Vigente desde el 26 de diciembre de 2026.</p>
    <p>Esta política explica qué datos usa la app <strong>Trust Country</strong>, para qué, quién los recibe y cómo puedes eliminarlos. Trust Country es una empresa privada. No es una entidad del gobierno ni la representa.</p>

    <section class="panel">
        <h2>Lo más importante</h2>
        <ul>
            <li>La app necesita una cuenta y guarda datos sensibles: citas, documentos médicos, pólizas y datos migratorios.</li>
            <li>No vendemos tus datos, no mostramos publicidad y no usamos herramientas de seguimiento.</li>
            <li>Puedes <a href="{{ route('eliminar-cuenta') }}">eliminar tu cuenta y tus datos</a> cuando quieras.</li>
        </ul>
    </section>

    <h2>Datos que nos das tú</h2>
    <ul>
        <li><strong>Para crear la cuenta:</strong> nombre, correo, contraseña y el código de la persona que te invitó.</li>
        <li><strong>En tu perfil, si quieres:</strong> teléfono, dirección, fecha de nacimiento y foto.</li>
        <li><strong>Tus citas:</strong> fecha, hora, tipo de cita y estado.</li>
        <li><strong>Tus reclamos:</strong> las fotos de documentos que subes. Pueden contener datos médicos o del seguro.</li>
        <li><strong>Tus reportes del asistente con IA:</strong> la respuesta que reportas, el motivo y tu comentario.</li>
    </ul>

    <h2>Datos que añade nuestro equipo</h2>
    <p>Para atender tu caso, el equipo de Trust Country puede guardar en tu cuenta:</p>
    <ul>
        <li>Historial médico, pólizas de seguro y la imagen de tu tarjeta de identificación o de seguro.</li>
        <li>Documentos de tu caso y notas sobre tus citas.</li>
        <li>Datos de tu proceso migratorio, como audiencias, asilo, permiso de trabajo y números de seguimiento.</li>
        <li>Los avisos que te enviamos.</li>
    </ul>

    <h2>Datos que se recogen solos</h2>
    <ul>
        <li><strong>Identificador de notificaciones</strong> de tu teléfono, para poder enviarte avisos.</li>
        <li><strong>Ubicación aproximada</strong>, solo mientras usas el mapa y si das permiso. No la guardamos.</li>
        <li><strong>Lugar de tus fotos:</strong> una foto que subes puede incluir el lugar donde se tomó, si tu teléfono lo guarda en ella.</li>
        <li><strong>Datos técnicos:</strong> dirección IP, número interno de tu cuenta, fecha del último uso y errores del servidor. Sirven para que el servicio funcione y sea seguro.</li>
    </ul>

    <h2>Para qué los usamos</h2>
    <ul>
        <li>Crear tu cuenta, dejarte entrar y protegerla.</li>
        <li>Gestionar tus citas, documentos, reclamos y trámites.</li>
        <li>Enviarte avisos sobre tus citas y tu cuenta.</li>
        <li>Felicitarte en tu cumpleaños, si guardaste tu fecha de nacimiento.</li>
        <li>Mostrarte hospitales y clínicas cercanas.</li>
        <li>Responder tus preguntas y revisar las respuestas de IA que reportas.</li>
    </ul>

    <h2>Quién recibe tus datos</h2>
    <p>El equipo autorizado de Trust Country ve los datos de tu cuenta para atenderte. Además usamos estos proveedores. Los que se conectan directamente con tu teléfono (Firebase, Groq, los mapas y Google) reciben también tu dirección IP.</p>
    <table>
        <tr><th scope="row">Hostinger</th><td>Aloja el servidor, la base de datos, los archivos y las copias de seguridad.</td></tr>
        <tr><th scope="row">Google Firebase</th><td>Entrega las notificaciones. Recibe el identificador de tu teléfono y el texto del aviso.</td></tr>
        <tr><th scope="row">Groq (Estados Unidos)</th><td>Genera las respuestas del asistente con IA. Recibe lo que escribes en ese chat, pero no tu nombre, tu correo ni tu cuenta. <a href="https://groq.com/privacy-policy">Su política</a></td></tr>
        <tr><th scope="row">OpenStreetMap y FOSSGIS</th><td>Muestran el mapa y los centros cercanos. Reciben tu ubicación aproximada. <a href="https://osmfoundation.org/wiki/Privacy_Policy">Su política</a></td></tr>
        <tr><th scope="row">Google</th><td>Busca centros cercanos cuando falla la búsqueda anterior. Recibe tu ubicación aproximada. <a href="https://policies.google.com/privacy">Su política</a></td></tr>
    </table>
    <p>Estos proveedores pueden tratar los datos en Estados Unidos o en otros países. También podemos entregar datos si la ley nos obliga. Si nos escribes por WhatsApp, Instagram o TikTok, se aplican también las políticas de esas empresas.</p>

    <h2>El asistente con IA</h2>
    <p>Las respuestas las genera una inteligencia artificial y pueden tener errores. No son un diagnóstico ni sustituyen a un profesional de la salud. No escribas en ese chat tu nombre, números de documentos ni otros datos que te identifiquen. La app no guarda la conversación: se pierde al cerrarla, salvo la respuesta que decidas reportar.</p>

    <h2>Permisos del teléfono</h2>
    <ul>
        <li><strong>Ubicación aproximada:</strong> para el mapa de centros cercanos.</li>
        <li><strong>Cámara y fotos:</strong> solo cuando eliges una foto de perfil o de un documento.</li>
        <li><strong>Notificaciones:</strong> para avisarte de tus citas.</li>
    </ul>
    <p>Puedes negarlos o quitarlos en los ajustes del teléfono. El resto de la app sigue funcionando.</p>

    <h2>Cómo los protegemos</h2>
    <ul>
        <li>Los datos viajan cifrados (HTTPS) entre la app y el servidor.</li>
        <li>La contraseña se guarda transformada, de modo que nadie puede leerla.</li>
        <li>Tus documentos solo se abren con tu cuenta o desde el panel del equipo de Trust Country.</li>
        <li>La foto de perfil se abre con un enlace largo al azar, sin contraseña. No uses una foto que no quieras que se vea.</li>
    </ul>
    <p>Ningún sistema es totalmente seguro. Si detectas un problema, escríbenos.</p>

    <h2>Cuánto tiempo los guardamos</h2>
    <ul>
        <li>Los datos de tu cuenta, mientras la tengas abierta.</li>
        <li>Las copias de seguridad del servidor, hasta 60 días.</li>
        <li>Los registros técnicos del servidor, hasta 14 días.</li>
        <li>Los documentos que descargas quedan en la carpeta Descargas de tu teléfono hasta que tú los borres.</li>
    </ul>

    <h2>Cómo eliminar tus datos</h2>
    <ul>
        <li><strong>Desde la app:</strong> Perfil, luego Configuración, y toca «Eliminar cuenta».</li>
        <li><strong>Sin la app:</strong> en <a href="{{ route('eliminar-cuenta') }}">la página para eliminar tu cuenta</a>.</li>
        <li><strong>Si no recuerdas tu contraseña:</strong> escríbenos y la eliminamos en un máximo de 30 días.</li>
    </ul>
    <p>Desinstalar la app no elimina tu cuenta.</p>

    <h2>Tus derechos</h2>
    <p>Puedes pedirnos una copia de tus datos, corregirlos, eliminarlos o preguntarnos cómo los usamos. Muchos los cambias tú en tu perfil. Para el resto, escríbenos y responderemos en un máximo de 30 días.</p>

    <h2>Menores de edad</h2>
    <p>La app es para mayores de 18 años. Si un menor nos dio sus datos, escríbenos y los borramos.</p>

    <h2>Cambios en esta política</h2>
    <p>Si cambiamos algo importante, actualizaremos esta página y su fecha, y te avisaremos en la app.</p>

    <h2>Contacto</h2>
    <p>Correo: <a href="mailto:{{ $correo }}">{{ $correo }}</a><br>
    WhatsApp: <a href="{{ $whatsapp }}">+1 786 302 2840</a></p>

    <section class="ingles" lang="en">
        <h2>Summary in English</h2>
        <ul>
            <li><strong>What we collect:</strong> name, email, password, referral code; optional phone, address, birth date and photo; appointments; photos of claim documents; AI answer reports; notification token; approximate location while you use the map; technical data such as IP address.</li>
            <li><strong>What our staff add:</strong> medical history, insurance policies, ID or insurance card, case documents, appointment notes, immigration case data and notifications.</li>
            <li><strong>Who receives it:</strong> our authorized staff, Hostinger (hosting), Google Firebase (notifications), Groq (AI chat text), OpenStreetMap, FOSSGIS and Google (map, approximate location). Those your phone connects to directly also receive your IP address. We do not sell data, show ads or use tracking tools.</li>
            <li><strong>How long we keep it:</strong> while your account is open. Server backups last up to 60 days and technical logs up to 14 days.</li>
            <li><strong>How to delete it:</strong> in the app (Perfil, Configuración, «Eliminar cuenta») or on <a href="{{ route('eliminar-cuenta') }}">this page</a>.</li>
            <li><strong>Contact:</strong> <a href="mailto:{{ $correo }}">{{ $correo }}</a>. The app is for people over 18.</li>
        </ul>
    </section>
</x-pagina-publica>
