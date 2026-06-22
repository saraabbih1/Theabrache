<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => config('admin.email')],
            ['name' => config('admin.name'), 'password' => config('admin.password'), 'is_admin' => true]
        );

        $collections = [
            ['Bracelets', 'bracelets', 'Hammered cuffs and sleek bangles made for stacking.', 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=800&q=80'],
            ['Earrings', 'earrings', 'Bold hoops and sculptural forms in gold and silver tones.', 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=800&q=80'],
            ['Necklaces', 'necklaces', 'Pearls, hearts and statement chains to layer your way.', 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80'],
            ['Rings', 'rings', 'Chunky organic rings with a polished, expressive finish.', 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=800&q=80'],
        ];
        $products = [
            ['atlas-cuff','bracelets','Atlas Hammered Cuff',420,10,'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=800&q=80','A wide hammered cuff with a warm golden finish. Bold alone, effortless in a stack.'],
            ['thread-bracelet','bracelets','Nora Stack Bangles',360,14,'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?auto=format&fit=crop&w=800&q=80','A mixed set of slim polished bangles and textured open cuffs.'],
            ['arc-hoops','earrings','Sculpted Dome Hoops',320,8,'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=800&q=80','Chunky rounded hoops with an organic silhouette and high-shine finish.'],
            ['pearl-drop','earrings','Flora Statement Earrings',390,7,'https://images.unsplash.com/photo-1635767798638-3e25273a8236?auto=format&fit=crop&w=800&q=80','Textured floral earrings designed to bring instant character to any look.'],
            ['amal-pendant','necklaces','Pearl Heart Toggle Necklace',460,6,'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80','Luminous pearls meet a sculptural heart pendant and statement toggle clasp.'],
            ['fine-light-chain','necklaces','Crystal Heart Chain',410,9,'https://images.unsplash.com/photo-1611085583191-a3b181a88401?auto=format&fit=crop&w=800&q=80','A polished golden chain punctuated with tiny crystal hearts.'],
            ['soleil-signet','rings','Molten Duo Ring',290,10,'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=800&q=80','A fluid statement ring inspired by melted metal and imperfect curves.'],
            ['dune-ring','rings','Dune Dome Ring',280,14,'https://images.unsplash.com/photo-1603561596112-db1d2372b4a3?auto=format&fit=crop&w=800&q=80','A smooth, weighty dome ring made for an expressive everyday stack.'],
        ];
        foreach ($collections as [$name,$slug,$description,$image]) Category::updateOrCreate(['slug'=>$slug], compact('name','slug','description','image'));
        foreach ($products as $i => [$oldSlug,$categorySlug,$name,$price,$stock,$image,$description]) {
            Product::updateOrCreate(['slug'=>$oldSlug], ['category_id'=>Category::where('slug',$categorySlug)->value('id'),'name'=>$name,'description'=>$description,'price'=>$price,'stock'=>$stock,'image'=>$image,'is_featured'=>$i<6,'is_active'=>true]);
        }
    }
}
