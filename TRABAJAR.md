# Cómo trabajamos

## Primera vez

```powershell
git clone https://github.com/xabidefuentes/2DAW32627_Reto_Grupo1.git
cd 2DAW32627_Reto_Grupo1
.\instalar.ps1 -Password "tu_contraseña"
.\servir.ps1
```

Si PowerShell no deja ejecutar scripts: `Set-ExecutionPolicy -Scope Process Bypass`.

`instalar.ps1` borra y vuelve a crear los datos de la base `txoko`.

## Cada tarea

1. Ponte al día y crea tu rama (nombre: `tu-nombre/lo-que-haces`):

```powershell
git switch main
git pull
git switch -c david/fotos-prueba
```

2. Trabaja y pasa los tests:

```powershell
.\probar.ps1
```

3. Sube la rama y abre una *pull request* en GitHub:

```powershell
git add -A
git commit -m "Fotos reales en los datos de prueba"
git push -u origin HEAD
```

4. Otro compañero la revisa y la une a `main`.

## Reglas

- La base de datos no se cambia: ni tablas ni columnas.
- Nada se sube directamente a `main`.
- Nunca se sube `.env` ni contraseñas.
- El CSS se edita en `txoko-laravel/public/css/txoko.css`; después `.\sincronizar-estilos.ps1`.
- Imágenes: solo propias o con licencia libre.

## El Rastro

Hace falta JDK 17 o superior, Maven y Tomcat 10.1. Se puede abrir `txoko-rastro/` en NetBeans.

```powershell
mvn -f txoko-rastro/pom.xml clean package
```

El fichero queda en `txoko-rastro/target/txoko-rastro.war`.
