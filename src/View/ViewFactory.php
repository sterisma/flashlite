<?php

/**
 * Perhatian:
 *  File ini merupakan bagian dari kode sumber perangkat lunak Flashlite.
 *  Anda diijinkan untuk memodifikasi sebagian atau keseluruhan kode, dan atau
 *  mendistribusikan, dan atau menyalin, dan atau mengambil keuntungan komersil 
 *  dari kode sumber ini secara parsial maupun keselurahan. 
 *  Dengan ketentuan wajib bagi Anda untuk selalu menyertakan klausa ini 
 *  (tanpa merubah kalimat ataupun isi) pada setiap kode sumber Anda.
 *  Dan juga wajib bagi Anda untuk selalu menyertakan file lisensi (MIT License)
 *  yang ada pada folder projek.
 *  Jika Anda tidak mengikuti klausa ini, maka Anda dianggap dengan sengaja 
 *  maupun tidak sengaja telah melanggar kode etik dan HAKI yang berlaku.
 * 
 *  ViewFactory.php
 * 
 * @author Galih Sterisma (https://github.com/sterisma)
 * @since 1.0.0
 */

declare(strict_types=1);

namespace Sterisma\Flashlite\View;

use Sterisma\Flashlite\Http\Responses\HtmlResponse;



/**
 * Penampil Halaman Web (HTML).
 */
final class ViewFactory
{
    private ?string $layout = null;
    private array $styles = [];
    private array $headScripts = [];
    private array $scripts = [];

    public function __construct(
        private readonly ViewRenderer $renderer
    ) {}

    /**
     * Mengembalikan file html berupa HtmlResponse.
     */
    public function make(string $view, array $data = []): HtmlResponse
    {
        // tanpa layout
        $content = $this->renderer
            ->render(
                $view,
                $data
            );

        // dengan layout
        if ($this->layout !== null) {
            $content = $this->renderer
                ->render(
                    $this->layout,
                    [
                        ...$data,
                        'content' => $content,
                        'styles' => $this->styles,
                        'headScripts' => $this->headScripts,
                        'scripts' => $this->scripts,
                    ]
                );
        }

        return new HtmlResponse($content);
    }

    /**
     * Menset layout ke dalam view.
     */
    public function layout(?string $layout = null): static
    {
        $this->layout = $layout;
        return $this;
    }

    /**
     * Menambahkan asset CSS ke dalam HEAD tag.
    */
    public function addStyle(string $style): static
    {
        $this->styles[] = $style;
        return $this;
    }

    /**
     * Menambahkan asset JS ke dalam HEAD tag.
    */
    public function addHeadScript(string $script): static
    {
        $this->headScripts[] = $script;
        return $this;
    }

    /**
     * Menambahkan asset JS ke dalam BODY tag.
    */
    public function addScript(array $script): static
    {
        $this->scripts[] = $script;
        return $this;
    }
}
