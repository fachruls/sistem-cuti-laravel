public function up(): void
{
    Schema::create('jenis_cuti', function (Blueprint $table) {
        $table->id();
        $table->string('nama_cuti');
        $table->integer('maks_hari');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('jenis_cuti');
}
