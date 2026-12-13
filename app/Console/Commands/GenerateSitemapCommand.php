<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\FanArt;
use App\Models\ForumCategory;
use App\Models\Mod;
use App\Models\Thread;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemapCommand extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Menghasilkan public/sitemap.xml langsung dari database PusatGTA6.id (hemat RAM untuk Hostinger Business)';

    public function handle(): int
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('home'))->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
            ->add(Url::create(route('articles.index', 'berita'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
            ->add(Url::create(route('articles.index', 'lore'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('articles.index', 'guides'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('articles.index', 'cheats'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('forum.index'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_HOURLY))
            ->add(Url::create(route('mods.index'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
            ->add(Url::create(route('gallery.index'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
            ->add(Url::create(route('map.index'))->setPriority(0.8)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(route('pages.tentang'))->setPriority(0.4)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create(route('pages.disclaimer'))->setPriority(0.4)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

        Article::query()
            ->published()
            ->select(['id', 'category', 'slug', 'updated_at'])
            ->chunkById(500, function ($articles) use ($sitemap): void {
                foreach ($articles as $article) {
                    $sitemap->add(
                        Url::create($article->publicUrl())
                            ->setLastModificationDate($article->updated_at)
                            ->setPriority(0.8)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    );
                }
            });

        ForumCategory::query()
            ->select(['id', 'slug', 'updated_at'])
            ->orderBy('sort_order')
            ->each(function (ForumCategory $cat) use ($sitemap): void {
                $sitemap->add(
                    Url::create(route('forum.category', $cat))
                        ->setLastModificationDate($cat->updated_at)
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                );
            });

        Thread::query()
            ->with('category:id,slug')
            ->select(['id', 'category_id', 'slug', 'last_activity_at', 'updated_at'])
            ->chunkById(500, function ($threads) use ($sitemap): void {
                foreach ($threads as $thread) {
                    if ($thread->category === null) {
                        continue;
                    }
                    $sitemap->add(
                        Url::create($thread->canonicalUrl())
                            ->setLastModificationDate($thread->last_activity_at ?? $thread->updated_at)
                            ->setPriority(0.7)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                    );
                }
            });

        Mod::query()
            ->approved()
            ->select(['id', 'slug', 'updated_at'])
            ->chunkById(500, function ($mods) use ($sitemap): void {
                foreach ($mods as $mod) {
                    $sitemap->add(
                        Url::create(route('mods.show', $mod))
                            ->setLastModificationDate($mod->updated_at)
                            ->setPriority(0.8)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    );
                }
            });

        FanArt::query()
            ->approved()
            ->select(['id', 'slug', 'updated_at'])
            ->chunkById(500, function ($arts) use ($sitemap): void {
                foreach ($arts as $art) {
                    $sitemap->add(
                        Url::create(route('gallery.show', $art))
                            ->setLastModificationDate($art->updated_at)
                            ->setPriority(0.7)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                    );
                }
            });

        $targetPath = public_path('sitemap.xml');
        $sitemap->writeToFile($targetPath);

        $this->info("Sitemap berhasil ditulis ke {$targetPath}");

        return self::SUCCESS;
    }
}
