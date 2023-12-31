mkdir exakat
cd exakat
curl -O -J 'https://www.exakat.io/versions/index.php?file=latest'
    
curl -O -J 'https://www.exakat.io/versions/index.php?file=latest.md5'
md5sum -c exakat-*.md5
// Example : 
// exakat-2.6.0.phar: OK

mv exakat-*.phar exakat.phar

php exakat.phar install -v 

php exakat.phar doctor