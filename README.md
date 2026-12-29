<p align="center"><picture><source media="(max-width: 767px) and (prefers-color-scheme: light)" srcset="docs/banner-light-mobile.svg"><source media="(max-width: 767px)" srcset="docs/banner-dark-mobile.svg"><source media="(prefers-color-scheme: light)" srcset="docs/banner-light.svg"><img src="docs/banner-dark.svg" width="100%" alt="Web 2 / Php Mvc: Gestión de usuarios para practicar el patrón MVC."></picture></p>

Práctica del curso de Web 2: gestión de usuarios en PHP, sin frameworks, organizada con el patrón **modelo, vista y controlador**.

<p align="center"><img src="docs/captura.png" width="85%" alt="Listado de usuarios con buscador y acciones"></p>

## Qué hace

- Inicio y cierre de sesión con contraseñas cifradas.
- Listado con buscador, registro, edición y eliminación de usuarios.
- Mensajes claros de éxito y de error.

## Arquitectura

```mermaid
flowchart LR
    N[Navegador] -->|?action=...| I[index.php<br/>enrutador]
    I --> C[UsuarioController]
    C --> M[UsuarioModel]
    M --> DB[(MySQL)]
    C --> V[Vistas]
    V -->|HTML| N
```

```mermaid
classDiagram
    class UsuarioController {
        -model
        +crear()
        +listar()
        +mostrarFormulario()
        +editar()
        +eliminar()
        +mostrarLogin()
        +login()
        +logout()
    }
    class UsuarioModel {
        -db
        +crear(nombre, password)
        +listar(busqueda)
        +obtenerPorId(id)
        +actualizar(id, nombre, password)
        +eliminar(id)
        +verificarCredenciales(nombre, password)
    }
    UsuarioController --> UsuarioModel : usa
```

## Rutas

| `action` | Método | Función |
|---|---|---|
| `list` | GET | Lista los usuarios; admite `q` para buscar |
| `form` | GET | Formulario de registro, o de edición si recibe `id` |
| `create` | POST | Registra un usuario |
| `edit` | POST | Actualiza un usuario |
| `delete` | POST | Elimina un usuario |
| `login` | GET y POST | Muestra el acceso e inicia la sesión |
| `logout` | POST | Cierra la sesión |

## Seguridad que se practica

- Consultas preparadas contra la inyección SQL.
- Contraseñas con `password_hash` y `password_verify`.
- Token CSRF en todos los formularios.
- Escape del texto que se muestra en HTML.
- Renovación del identificador de sesión al entrar.

## Ejecutarlo en local

Necesitas PHP 8.1 o superior con `mysqli` y `mbstring`, y MySQL o MariaDB. XAMPP ya incluye todo.

```bash
git clone https://github.com/Gerson896/mi-web2-static.git
cd mi-web2-static
mysql -u root < database/web2.sql
php -S localhost:8000 -t public
```

Abre `http://localhost:8000` y entra con el usuario de demostración `admin` y la contraseña `Admin123*`. Cámbiala después del primer acceso.

Si tu base de datos no usa la configuración de XAMPP, define `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS`.

## Estructura

```text
├── public/       Punto de entrada y estilos
├── controller/   Validación y lógica de cada acción
├── model/        Conexión y consultas
├── view/         Páginas y partes comunes
└── database/     Script de la base de datos
```

---

<p align="center"><a href="https://github.com/Gerson896">Gerson Chamorro</a> · <a href="https://gerson-chamorro-portfolio.web.app/">Portafolio</a></p>
