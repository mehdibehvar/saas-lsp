    <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    return new class extends Migration
    {
        /**
         * Run the migrations.
         *
         * @return void
         */
        public function up()
        {
            Schema::table('cms_posts', function (Blueprint $table) {
                $table->unsignedBigInteger('author_id')->change();

                $table->foreign('author_id')
                    ->on('users')
                    ->references('id')
                    ->cascadeOnDelete();
            });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::table('cms_posts', function (Blueprint $table) {
                $table->bigInteger('author_id')->change();
                $table->dropForeign('cms_posts_author_id_foreign');
            });
        }
    };
