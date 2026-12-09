<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('toko')) {
            Schema::create('toko', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nama_toko');
                $table->string('alamat_toko')->nullable();
                $table->string('no_telepon')->nullable();
                $table->text('deskripsi')->nullable();
            });
        }

        if (Schema::hasTable('produk') && ! Schema::hasColumn('produk', 'toko_id')) {
            Schema::table('produk', function (Blueprint $table) {
                $table->unsignedInteger('toko_id')->nullable();
            });
        }

        if (Schema::hasTable('keranjang') && ! Schema::hasColumn('keranjang', 'id_user')) {
            Schema::table('keranjang', function (Blueprint $table) {
                $table->unsignedInteger('id_user')->nullable()->index();
            });
        }

        if (Schema::hasTable('keranjang') && ! Schema::hasColumn('keranjang', 'id_produk')) {
            Schema::table('keranjang', function (Blueprint $table) {
                $table->unsignedInteger('id_produk')->nullable()->index();
            });
        }

        if (Schema::hasTable('pesanan') && ! Schema::hasColumn('pesanan', 'id_user')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->unsignedInteger('id_user')->nullable()->index();
            });
        }

        if (Schema::hasTable('pesanan') && ! Schema::hasColumn('pesanan', 'no_telepon')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->string('no_telepon', 30)->nullable();
            });
        }

        if (Schema::hasTable('pesanan') && ! Schema::hasColumn('pesanan', 'alamat_pengiriman')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->text('alamat_pengiriman')->nullable();
            });
        }

        if (Schema::hasTable('pesanan') && ! Schema::hasColumn('pesanan', 'metode_pembayaran')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->string('metode_pembayaran', 30)->nullable();
            });
        }

        if (Schema::hasTable('pesanan') && ! Schema::hasColumn('pesanan', 'biaya_pengiriman')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->unsignedInteger('biaya_pengiriman')->default(0);
            });
        }

        if (! Schema::hasTable('detail_pesanan')) {
            Schema::create('detail_pesanan', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('id_pesanan')->index();
                $table->unsignedInteger('id_produk')->nullable()->index();
                $table->string('nama_produk');
                $table->string('nama_toko')->default('Toko JoyBite');
                $table->unsignedInteger('jumlah');
                $table->unsignedInteger('harga');
                $table->unsignedInteger('subtotal');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');

        if (Schema::hasTable('pesanan')) {
            foreach (['biaya_pengiriman', 'metode_pembayaran', 'alamat_pengiriman', 'no_telepon'] as $column) {
                if (Schema::hasColumn('pesanan', $column)) {
                    Schema::table('pesanan', function (Blueprint $table) use ($column) {
                        $table->dropColumn($column);
                    });
                }
            }

            if (Schema::hasColumn('pesanan', 'id_user')) {
                Schema::table('pesanan', function (Blueprint $table) {
                    $table->dropIndex(['id_user']);
                    $table->dropColumn('id_user');
                });
            }
        }

        if (Schema::hasTable('keranjang')) {
            foreach (['id_produk', 'id_user'] as $column) {
                if (Schema::hasColumn('keranjang', $column)) {
                    Schema::table('keranjang', function (Blueprint $table) use ($column) {
                        $table->dropIndex([$column]);
                        $table->dropColumn($column);
                    });
                }
            }
        }
    }
};
