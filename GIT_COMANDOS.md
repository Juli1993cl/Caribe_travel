# Comandos Git paso a paso

Guía rápida para trabajar con `Caribe_travel` desde PowerShell.

## 1. Entrar al proyecto

```powershell
cd C:\xampp\htdocs\php-caribe
```

## 2. Revisar el estado

```powershell
git status
git branch --show-current
git remote -v
```

## 3. Descargar cambios del repositorio

```powershell
git fetch origin
git pull origin main
```

Si estás trabajando en otra rama, reemplaza `main` por el nombre de esa rama.

## 4. Crear una rama para una nueva función

```powershell
git switch main
git pull origin main
git switch -c nombre-de-la-funcion
```

Ejemplo:

```powershell
git switch -c mejora-formulario
```

## 5. Revisar los cambios realizados

```powershell
git status
git diff
git diff --check
```

## 6. Preparar los archivos

Agregar todos los cambios:

```powershell
git add -A
```

Agregar un archivo específico:

```powershell
git add nombre-del-archivo.php
```

Revisar lo que quedará en el commit:

```powershell
git diff --cached
```

## 7. Crear un commit

```powershell
git commit -m "Describe brevemente el cambio"
```

Ejemplos:

```powershell
git commit -m "Actualizar panel de administración"
git commit -m "Corregir validación del formulario"
```

## 8. Subir la rama a GitHub

Para una rama nueva:

```powershell
git push -u origin nombre-de-la-funcion
```

Para una rama que ya existe en GitHub:

```powershell
git push origin nombre-de-la-funcion
```

La rama actual del proyecto es:

```powershell
feature/admin-dashboard
```

Para actualizarla:

```powershell
git push origin feature/admin-dashboard
```

## 9. Actualizar `main`

Después de revisar y aprobar la rama en GitHub, puedes fusionarla localmente:

```powershell
git switch main
git pull origin main
git merge feature/admin-dashboard
git push origin main
```

## 10. Ver el historial

```powershell
git log --oneline --decorate --graph -10
```

Ver el último commit:

```powershell
git log -1 --oneline
```

## 11. Deshacer cambios sin publicar

Deshacer cambios de un archivo que todavía no fue agregado:

```powershell
git restore nombre-del-archivo.php
```

Quitar un archivo del área de preparación, pero conservar sus cambios:

```powershell
git restore --staged nombre-del-archivo.php
```

Modificar el último commit antes de hacer push:

```powershell
git add -A
git commit --amend --no-edit
```

## 12. Resolver un conflicto de merge

```powershell
git status
```

Abre los archivos indicados, corrige las marcas de conflicto y después ejecuta:

```powershell
git add archivo-corregido.php
git commit -m "Resolver conflicto de merge"
git push origin nombre-de-la-funcion
```

Cancelar el merge si todavía no has terminado de resolverlo:

```powershell
git merge --abort
```

## Flujo recomendado completo

```powershell
cd C:\xampp\htdocs\php-caribe
git switch main
git pull origin main
git switch -c nombre-de-la-funcion
# Realiza tus cambios
git status
git diff --check
git add -A
git commit -m "Describe el cambio"
git push -u origin nombre-de-la-funcion
```

## Recomendaciones

- Ejecuta `git status` antes y después de cada operación importante.
- No subas contraseñas, claves API ni archivos con credenciales privadas.
- Usa mensajes de commit claros y breves.
- No uses `git reset --hard` si no estás seguro: puede borrar cambios locales.
- Antes de fusionar una rama, verifica que la aplicación y las pruebas funcionen.
