# DIAS - Server Başlatma Təlimatı

## Serveri necə başlatmaq olar?

### Əmr:
```bash
php -c php.ini -d upload_tmp_dir=/Users/javad/Developer/diplomis/tmp -S localhost:8090
```

VƏ YA

```bash
php -c php.ini -d upload_tmp_dir=/Users/javad/Developer/diplomis/tmp -S localhost:8091
```

### Brauzer üçün URL:
- http://localhost:8090/sing-in.html (əgər 8090 portu işləyirsə)
- http://localhost:8091/sing-in.html (əgər 8091 portu işləyirsə)

### Login məlumatları:
- **Username**: admin
- **Password**: admin

## Qeyd:
- `tmp/` qovluğu fayl yükləmələri üçün lazımdır
- `uploads_file/` qovluğunda yüklənən fayllar saxlanılır
- `sessions/` qovluğunda istifadəçi sesiyaları saxlanılır

## Problemlər:
Əgər "Address already in use" xətası alarsan, başqa port istifadə et (məs: 8091, 8092)
