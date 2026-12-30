<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioDetailControllerTest extends TestCase
{
    public function test_experience_detail_includes_responsibilities_and_safe_documentation(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put(
            'portfolio-documents/experience/ecnore-executive-karaoke/website.pdf',
            '%PDF-1.4',
        );
        Storage::disk('public')->put(
            'portfolio-documents/experience/ecnore-executive-karaoke/unsafe.php',
            '<?php echo "unsafe";',
        );

        $this->getJson('/portfolio-details/experience/ecnore-executive-karaoke')
            ->assertOk()
            ->assertJsonPath('title', 'Digital Marketing')
            ->assertJsonPath('responsibilities.0', 'Melakukan deployment dan pengelolaan website resmi perusahaan.')
            ->assertJsonPath(
                'documentation_folder',
                'storage/app/public/portfolio-documents/experience/ecnore-executive-karaoke',
            )
            ->assertJsonCount(1, 'documentation')
            ->assertJsonPath('documentation.0.name', 'website.pdf');
    }

    public function test_project_detail_includes_technologies_and_documentation_directory(): void
    {
        Storage::fake('public');

        $this->getJson('/portfolio-details/projects/encore-company-profile-erp')
            ->assertOk()
            ->assertJsonPath('title', 'Encore Company Profile & Basic ERP System')
            ->assertJsonPath('technologies.0', 'Laravel')
            ->assertJsonPath(
                'documentation_folder',
                'storage/app/public/portfolio-documents/projects/encore-company-profile-erp',
            )
            ->assertJsonCount(0, 'documentation');
    }

    public function test_unknown_portfolio_detail_returns_not_found(): void
    {
        $this->getJson('/portfolio-details/experience/unknown-employer')
            ->assertNotFound();
    }
}
