# Estándar de codificación — Equipo 3 · Nature Earth

Documento normativo del equipo para el proyecto formativo **Nature Earth** (SENA · ADSO).
Alineado con SRS v5.2 (30/11/2026), Stack v2.0, Tecnologías v3.0, Metodología v3.0 y
Especificación de la Base de Datos v2.0. Ante cualquier discrepancia prevalece la versión
vigente de esos documentos.

Lenguajes del proyecto: TypeScript, JavaScript, Java 17 LTS (Spring Boot 3.2.x) y SQL
(PostgreSQL 15+ / PostGIS 3.x).

## 1. Nombrado

- **Language:** todos los identificadores de código, archivos, carpetas, esquemas y columnas
  de base de datos se escriben en **inglés**, sin tildes ni `ñ`.
- **Interfaz:** el texto visible para el usuario se escribe en español por defecto y se
  traduce al inglés mediante `react-i18next`; nunca se mezclan ambos idiomas en una misma
  clave de traducción.

| Element | Convention | Example |
| --- | --- | --- |
| Variables | `camelCase` | `speciesList` |
| Functions / Methods | `camelCase` (verb + noun) | `fetchSpeciesById()` |
| Classes / React Components | `PascalCase` | `SpeciesController`, `GlobeView` |
| Constants | `UPPER_SNAKE_CASE` | `DEFAULT_SUBSCRIPTION_PLAN` |
| Java packages | lowercase, dot-separated under `com.natureearth.<module>` | `com.natureearth.species` |
| Java DTO / Entity / Service / Repository | `PascalCase` with role suffix | `SpeciesDto`, `Species`, `SpeciesService`, `SpeciesRepository` |
| External API clients | `PascalCase` with `Client` suffix | `INaturalistClient`, `IucnClient`, `NcbiClient` |
| Files (code / components) | `PascalCase` or `kebab-case` | `SpeciesCard.tsx`, `species-service.ts` |
| Folders | `kebab-case` | `species-catalog`, `auth-module` |
| Database tables & columns | `snake_case` (plural tables) | `species_sources`, `scientific_name` |
| Database views | `v_` prefix + `snake_case` | `v_species_with_sources`, `v_stats_general` |
| Database triggers | `snake_case`, verb first | `apply_subscription_plan`, `set_updated_at` |
| JSON in REST responses | `camelCase`; the DTO maps to `snake_case` columns | `commonNameEs` ← `common_name_es` |

### 1.1 Vocabulario canónico

Estos valores se usan literalmente en código, SQL y analítica; no se inventan sinónimos.

| Concepto | Valores | Ubicación |
| --- | --- | --- |
| Roles | `ADMIN`, `COMMON` | catálogo `roles`, claim JWT `role_code` |
| Planes | `CASUAL`, `STUDENT`, `RESEARCHER` | catálogo `plans`, claim JWT `plan_code` |
| Estado de suscripción | `ACTIVE` (una sola por usuario) | `subscriptions.status` |
| Campos con fuente | `scientific_name`, `common_name_es`, `common_name_en`, `habitat`, `conservation_status`, `ncbi_taxon_id` | `species_sources.field_name` |
| Modo de coincidencia | `exact`, `fuzzy` | `search_history.match_type` |
| Política de respuesta del chat | `EXACT`, `APPROXIMATE`, `UNSAFE` | `chat_history.response_policy` |
| Intención del chat | `chat_history.intent` | registrada en cada mensaje; `UNSAFE` se destaca por separado |
| Fuentes canónicas | `iNaturalist`, `IUCN`, `NCBI`, `Semantic Scholar` | `species_sources.source_name`, `species_cache.external_source` |

`GBIF` solo se evalúa como refuerzo taxonómico opcional; no sustituye a las cuatro fuentes
canónicas.

## 2. Formato

- **Indentation:** 2 spaces (no tabs) for source code and configuration, aligned with `.editorconfig`.
- **Encoding:** UTF-8 y finales de línea LF, incluidas las exportaciones CSV.
- **Quotes:** single quotes (`'...'`) for strings in TypeScript/JavaScript and double quotes (`"..."`) in Java, JSON, and HTML/JSX attributes when standard.
- **Max line length:** Keep lines up to 100 characters maximum whenever practical.
- **Braces:** opening braces `{` on the same line (K&R / standard style) and closing braces `}` on a new line.

## 3. Comentarios y documentación

- **When to comment:** explain *why* a non-obvious decision, business rule, or workaround exists (for example, plan access checks or verified data source rules); avoid redundant comments that only repeat what the code already states.
- **How to document functions & endpoints:** document public services, complex functions and API endpoints with parameters, return values, plan/role requirements and error cases. Los endpoints REST se describen con **SpringDoc OpenAPI** y su Swagger UI debe reflejar los códigos de respuesta reales.
- **What `README.md` must include:** project overview; tech stack (React 18 + TypeScript 5 + Vite 5 + Tailwind 3 + shadcn/ui + Zustand 4 + TanStack Query 5 + Globe.gl 2 + Axios + react-i18next + React Router 6; Java 17 + Spring Boot 3.2.x + Spring Data JPA + Spring Security 6 + SpringDoc + Maven + Caffeine + JWT + BCrypt + Bucket4j; PostgreSQL 15+ / PostGIS 3 + Supabase; iNaturalist, IUCN Red List, NCBI Taxonomy y Semantic Scholar; Wompi; Vercel, Render, GitHub Actions, Sentry y Google Analytics); integrantes y responsabilidades; instrucciones de instalación y ejecución; variables de entorno; y enlace a `ESTANDAR.md`.
- **Secretos:** documentar las variables en `.env.example` con valores vacíos o de ejemplo. Nunca registrar tokens de APIs, credenciales de Wompi ni contraseñas en el repositorio.
- **Trazabilidad en PRs:** indicar los RF/RNF/HU que cubre el cambio y el criterio de aceptación verificado.

## 4. Estructura de carpetas

```
project/
├── docs/                  # SRS, metodología, tecnologías, stack y especificación de BD
├── backend/               # Java 17 + Spring Boot 3.2.x (Maven)
│   └── src/
│       ├── main/java/com/natureearth/
│       │   ├── config/        # configuración, CORS, caché, SpringDoc
│       │   ├── controller/    # endpoints REST
│       │   ├── service/       # AuthService, SubscriptionService, SpeciesService,
│       │   │                  # ChatbotService, SearchService, AdminAnalyticsService
│       │   ├── repository/    # Spring Data JPA
│       │   ├── entity/        # mapeo del núcleo curado
│       │   ├── dto/           # contrato JSON con el frontend
│       │   ├── security/      # JWT, BCrypt, verificación de plan
│       │   ├── client/        # INaturalistClient, IucnClient, NcbiClient, SemanticScholarClient
│       │   └── scheduler/     # SpeciesCollectorService (agente de recolección)
│       └── main/resources/
│           ├── application.yml
│           └── db/migration/
├── frontend/              # React 18 + TypeScript + Vite
│   ├── public/            # archivos estáticos accesibles desde el navegador
│   └── src/
│       ├── components/    # componentes reutilizables (GlobeView, ChatWindow, QuickReplies)
│       ├── pages/         # vistas y rutas
│       ├── hooks/
│       ├── store/         # estado global con Zustand
│       ├── services/      # Axios + TanStack Query
│       ├── i18n/          # Recursos de español e inglés
│       └── styles/        # Tailwind + shadcn/ui
├── database/              # bd-esquema-v1.0.sql, scripts y datos de prueba
├── tests/                 # pruebas unitarias, de integración y E2E
├── visits/                # visitas de otros equipos
├── .github/workflows/     # GitHub Actions (CI/CD)
├── .editorconfig
├── .env.example
├── .gitignore
├── ESTANDAR.md
└── README.md
```

Reglas: nombres de carpetas en minúsculas y sin tildes; cada carpeta tiene una sola
responsabilidad; los binarios de imágenes **nunca** se guardan en la base de datos ni en el
repositorio (solo `image_url` hacia almacenamiento compatible con S3); contraseñas, tokens y
archivos temporales nunca se commitean (usar `.gitignore`).

## 5. Git: ramas, commits y pull requests

**Branches:** `type/short-description`, en minúsculas con guiones.

| Type | Use | Example | Merge en |
| --- | --- | --- | --- |
| feature | nueva funcionalidad | `feature/globe-3d` | `develop` |
| fix | corrección de errores | `fix/fuzzy-search` | `develop` |
| docs | documentación | `docs/standard-git` | `develop` |
| chore | configuración y tareas | `chore/editorconfig` | `develop` |
| hotfix | Fixes urgentes en producción | `hotfix/payment-callback` | `main` y `develop` |

**Flujo:** `main` es producción y `develop` es integración. Toda rama nace de `develop`
(excepto `hotfix/*`, que nace de `main`). Nunca se trabaja directamente en `main` ni en
`develop`; todo cambio pasa por un PR.

**Commits:** formato `type: descripción en presente`, máximo 72 caracteres. Ejemplo:
`fix: correct form validation`. Si cierra un issue, añadir `Closes #N`.

**Pull requests:**
- Título igual al mensaje del commit y `Closes #N` en la descripción.
- Otro integrante revisa y aprueba; nadie mergea su propio PR.
- Los conflictos se resuelven antes de hacer merge y la rama debe estar actualizada.
- Antes del merge se cumplen los criterios de la Definition of Done (sección 8).

**Versions:** semantic versioning MAJOR.MINOR.PATCH (v1.0.0, v1.0.1).

## 6. Arquitectura y datos

- **Modelo híbrido:** núcleo curado local (`species`, `conservation`, `taxonomy`, `papers`)
  para todo lo que se muestra, más una capa de caché (`species_cache`) para respuestas de APIs.
  La aplicación web lee la base local; no depende de la disponibilidad de las APIs en tiempo real.
- **Trazabilidad por campo:** todo campo publicado debe tener una fila válida en
  `species_sources` (`field_name`, `source_name`, `reference`, `fetched_at`). Sin fuente, el
  campo no se muestra en ninguna ficha ni vista. Las vistas por plan leen siempre esa trazabilidad.
- **Caché:** antes de consultar una API se verifica una fila vigente en `species_cache`;
  `expires_at` por defecto es de 7 días. El agente diario deduplica por nombre científico y
  registra insertados/actualizados.
- **Identificadores y catálogos:** claves primarias `UUID`. Roles y planes son catálogos,
  nunca cadenas libres. `apply_subscription_plan` sincroniza `users.plan_code` con
  `subscriptions`; un usuario solo puede tener una suscripción `ACTIVE` (índice único parcial).
- **Geoespacio y búsqueda:** `species_locations` usa `GEOGRAPHY(POINT, 4326)` y
  `country`/`subdivision` usan `GEOGRAPHY(MULTIPOLYGON, 4326)`, ambos con índice GiST.
  `pg_trgm` indexa `common_name_es`, `common_name_en` y `scientific_name`. `pgvector` queda
  como extensión opcional sujeta a decisión de alcance, no es obligatoria en fase 1.
- **Backend manda:** la verificación de plan y rol se hace siempre en backend, nunca solo en
  el frontend. El chatbot responde únicamente desde la base curada y rechaza peticiones sobre
  modelo, versión o arquitectura interna.

## 7. Seguridad y privacidad

- Contraseñas con BCrypt; autenticación JWT con expiración configurable; CORS y rate
  limiting (Bucket4j) en endpoints públicos y protegidos.
- Los secretos de APIs y de Wompi se gestionan fuera del repositorio, mediante variables de entorno.
- El cobro se realiza con Wompi; **nunca** se almacenan datos de tarjeta.
- Los reportes de casos y las respuestas de encuesta se guardan de forma anónima y respetan el
  consentimiento del usuario; el perfil de respondiente es opcional y editable.
- Las exportaciones CSV incluyen códigos y texto, excluyen datos sin consentimiento y usan UTF-8.

## 8. Pruebas y Definition of Done

Una historia solo se considera terminada cuando cumple la Definition of Done acordada en la
Metodología v3.0:

1. Código escrito y funcionando.
2. Code review aprobada por un integrante distinto del autor.
3. Tests unitarios pasando (se escriben desde la primera historia).
4. Funcionalidad verificada en staging.
5. Documentación actualizada (incluye Swagger y README cuando aplique).
6. Sin bugs de severidad alta.
7. Aceptada por el Product Owner.

Los cambios que afecten búsqueda, fichas por plan, chatbot o trazabilidad añaden además una
prueba que verifique el comportamiento para cada plan (`CASUAL`, `STUDENT`, `RESEARCHER`) y
para un administrador.

## 9. Objetivos de calidad

Los objetivos verificables del SRS v5.2 que toda implementación debe respetar:

| RNF | Objetivo |
| --- | --- |
| RNF-01 Rendimiento | Globo < 3 s; chatbot < 2 s; API ≥ 100 usuarios concurrentes; agente < 30 min. |
| RNF-02 Disponibilidad | 99 % mensual. |
| RNF-03 Seguridad | BCrypt, JWT, CORS, rate limiting, plan en backend, secretos fuera del repo. |
| RNF-04 Escalabilidad | Índices PostGIS y `pg_trgm` y uso de caché ante crecimiento de datos. |
| RNF-05 Compatibilidad | Chrome, Firefox, Safari y Edge actuales; escritorio y móvil; WebGL. |
| RNF-06 Confiabilidad | Todo dato con fuente citada; sin fuente, campo oculto; lectura desde BD local. |
| RNF-07 Usabilidad | Interfaz intuitiva; globo usable con mouse y táctil. |
| RNF-08 Mantenibilidad | Código modular, integración continua y pruebas unitarias. |
| RNF-09 Almacenamiento externo | Imágenes como URL; la BD conserva solo `image_url`. |
| RNF-10 Caché | Datos poco cambiantes en caché; `expires_at` de 7 días. |
| RNF-11 Accesibilidad | WCAG 2.1 nivel AA: lector de pantalla, teclado y alto contraste. |
| RNF-12 Privacidad | Acceso por plan y rol verificado en backend; política de datos personales. |
