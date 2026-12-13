const fs = require('fs');

function checkBalance(filename) {
    const html = fs.readFileSync(filename, 'utf8');
    let openCount = 0;
    let closeCount = 0;
    
    const openMatches = html.match(/<div\b[^>]*>/gi) || [];
    const closeMatches = html.match(/<\/div>/gi) || [];
    
    console.log(`${filename}: Open: ${openMatches.length}, Close: ${closeMatches.length}`);
}

checkBalance('d:/Semester 4/Proyek Sistem Informasi/Wanderlust Tugas Akhir/wanderlust/resources/views/layouts/wisatawan.blade.php');
checkBalance('d:/Semester 4/Proyek Sistem Informasi/Wanderlust Tugas Akhir/wanderlust/resources/views/wisatawan/home.blade.php');
