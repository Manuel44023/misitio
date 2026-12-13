# UT04 · P03 · Las cookies por dentro

**Nombre y apellidos:**

> Contesta debajo de cada apartado. Guarda las capturas en una carpeta `capturas/` y enlázalas así: `![Cookies de la P01](capturas/p03-1.png)`.

## 1. Ver

| Cookie | Valor | Caducidad | HttpOnly | Secure | SameSite |
|---|---|---|---|---|---|
| visitas | 2 | 2027-01-12T11:08:35.836Z | Sí | No | Lax |
| ultima_visita | 1797160115 | 2027-01-12T11:08:35.836Z | Sí | No | Lax |

Captura:

![Cookies](capturas/p03-1.png)

## 2. Seguir el intercambio

Cabecera `Cookie` de la petición:

```text
visitas=2; ultima_visita=1797160115
```

Cabeceras `Set-Cookie` de la respuesta:

```text
set-cookie visitas=3; expires=Tue, 12 Jan 2027 11:43:06 GMT; Max-Age=2592000; path=/; HttpOnly; SameSite=Lax

set-cookie ultima_visita=1797162186; expires=Tue, 12 Jan 2027 11:43:06 GMT; Max-Age=2592000; path=/; HttpOnly; SameSite=Lax
```

¿Coinciden los valores? ¿Por qué?

 No, la cabecera `Cookie` envía los valores que el navegador tenía guardados. El servidor lee esos valores, suma 1 y devuelve los nuevos con `Set-Cookie`. Estos se enviarán en la siguiente petición.

## 3. Manipular

- Con `visitas=abc`: el contador vuelve a 1. "abc" no es un entero, `filter_var()` lo rechaza, el código usa 0 y suma 1.

  ![Cookies con visitas=abc](capturas/p03-3-abc.png)

- Con `visitas=99999`: sale la visita 100000. Es un entero válido, así que la aplicación lo acepta y suma 1.

  ![Cookies con visitas=99999](capturas/p03-3-99999.png)

- ¿Qué impide que alguien se invente su número de visitas? Nada. La cookie está en el navegador y el usuario puede cambiarla. Para evitarlo habría que guardar el contador en el servidor.



## 4. Manipular el JSON

- Qué ves: la página sale con los valores por defecto (tema claro, letra normal y español) y no da error.

  ![Cookie preferencias manipulada](capturas/p03-4.png)

- Qué parte de tu código lo ha resuelto:

Qué parte de tu código lo ha resuelto: la función validarPreferencias(). Cuando se carga la página, el código lee la cookie con json_decode() y se la pasa a esta función. La función comprueba con in_array() si cada valor está en la lista de valores permitidos ($permitidos). Como "rosa", "enorme" y "fr" no están en la lista, los sustituye por los valores por defecto ($porDefecto).

## 5. Sin navegador

Salida de la tercera orden:

```text
HTTP/1.1 200 OK
Server: nginx/1.25.2
Date: Sun, 13 Dec 2026 18:20:42 GMT
Content-Type: text/html; charset=UTF-8
X-Powered-By: PHP/8.4.25
Set-Cookie: visitas=2; expires=Tue, 12 Jan 2027 18:20:42 GMT; Max-Age=2592000; path=/; HttpOnly; SameSite=Lax
Set-Cookie: ultima_visita=1797186042; expires=Tue, 12 Jan 2027 18:20:42 GMT; Max-Age=2592000; path=/; HttpOnly; SameSite=Lax

...
<p class="is-size-4">Es tu visita número <strong>2</strong>.</p>
<p class="mt-2">Tu última visita fue el <strong>13/12/2026 a las 19:20</strong>.</p>
...
```

Captura:

![Tercera orden de curl](capturas/p03-5.png)

- Número de visita que aparece y por qué: aparece la visita 2. En la segunda orden curl guardó la cookie `visitas=1` en `galletas.txt`, y en la tercera la envió, así que el servidor sumó 1.
- `-i`: muestra las cabeceras de la respuesta además del HTML.
- `-c`: guarda en un archivo las cookies que manda el servidor con `Set-Cookie`.
- `-b`: envía al servidor las cookies guardadas en ese archivo.
- Contenido de `galletas.txt`:

## 6. Enviar lo que quieras

- Número que aparece: 42

  ![Visita 42 con curl](capturas/p03-6.png)

- Conclusión:
no hay que fiarse de una cookie porque se puede mandar cualquier valor
## 7. JavaScript

- Resultado en la P01:

  ![document.cookie en la P01](capturas/p03-7-p01.png)

- Resultado en la P02:

  ![document.cookie en la P02](capturas/p03-7-p02.png)



- Explicación: Explicación: las cookies se crean con `httponly` => true, así que el navegador no deja que JavaScript las lea