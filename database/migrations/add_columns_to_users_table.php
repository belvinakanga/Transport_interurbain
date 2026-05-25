public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('telephone')->nullable()->after('email');
        $table->string('role')->default('voyageur')->after('password');
        $table->date('date_inception')->nullable()->after('role');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['telephone', 'role', 'date_inception']);
    });
}