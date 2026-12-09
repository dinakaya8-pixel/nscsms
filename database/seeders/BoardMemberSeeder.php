<?php

namespace Database\Seeders;

use App\Models\BoardMember;
use Illuminate\Database\Seeder;

class BoardMemberSeeder extends Seeder
{
    public function run(): void
    {
        $boardPresident = $this->seedMember(
            'LEAH MOORE-MANGADA, PhD',
            'President Board of Trustees / President Emeritus',
            null,
            0,
            null,
        );

        $this->seedGroup('Board of Trustees', [
            ['Melvin Moore-Mangada', 'Vice President'],
            ['Randolph M. Urgino', 'Board Secretary'],
            ['Deo Justiniano M. Singzon', 'Treasurer'],
            ['Cheryl Angelica Victoria M. Singzon', 'Trustee'],
            ['Daphne Rose U. Savage', 'Trustee'],
        ], $boardPresident->id);

        $schoolPresident = $this->seedMember(
            'Julie G. Castillo,PhD',
            'School President',
            'Administration',
            0,
            $boardPresident->id,
        );

        $administrators = $this->seedGroup('Administration', [
            ['Ma. Helena V. Alumbres, JD, PhD', 'College Dean'],
            ['Eduardo M. Testibia', 'Admin Officer'],
            ['Deo Justiniano M. Singzon', 'School Physician'],
            ['Jennifer V. Mijares', 'Finance Officer'],
            ['Atty. Rached P. Rondina', 'Legal Counsel'],
        ], $schoolPresident->id);

        $dean = $administrators['College Dean'];
        $coordinators = $this->seedGroup('Program/Course Coordinators', [
            ['Erlinda Eufracio, PhD', 'BEED Coordinators'],
            ['Lilia Hena, PhD', 'BSED Coordinators'],
            ['Tatiana Gallenero, MS', 'BSHM Coordinator'],
            ['Mar Riel C. Abuke, LPT', 'BSIT Coordinator'],
            ['Saul T. Camarillo,LPT,MAPA,JD', 'BSOA Coordinator'],
            ['Mindanilla V. Paredes, LPT', 'SAS Coordinator'],
            ['Jonathan Galing, MS', 'NSTP Coordinator'],
            ['Maria Delorino', 'School Press Coordinator'],
        ], $dean->id);

        $educationFaculty = [
            ['Erlinda Beros', 'Faculty'],
            ['Myrna D. Corocoto, PhD', 'Faculty'],
            ['Nida Orsolino, MEM', 'Faculty'],
            ['Maria Delorino', 'Faculty'],
            ['Pablo Eufracio, PhD', 'Faculty'],
            ['Eva Ejercito, MAED', 'Faculty'],
        ];

        $this->seedGroup(
            'Education Department Faculty (BEED/BSED-Filipino)',
            $educationFaculty,
            $coordinators['BEED Coordinators']->id,
        );

        $facultyGroups = [
            [
                'label' => 'BSHM Department Faculty',
                'parent_id' => $coordinators['BSHM Coordinator']->id,
                'members' => [
                    ['Garry Quiling, LPT', 'Faculty'],
                    ['Lorelyn Kimberly Huerto', 'Faculty'],
                    ['Karl Pahimnayan', 'Faculty'],
                ],
            ],
            [
                'label' => 'BSOA Department Faculty',
                'parent_id' => $coordinators['BSOA Coordinator']->id,
                'members' => [
                    ['Mindanilla V. Paredes, LPT', 'Faculty'],
                    ['Ethel C. Cuyco, PhD, MNSA', 'Faculty'],
                    ['Julita Gatongay, PhD', 'Faculty'],
                    ['Milagros Cardenas', 'Faculty'],
                ],
            ],
            [
                'label' => 'BSIT Department Faculty',
                'parent_id' => $coordinators['BSIT Coordinator']->id,
                'members' => [
                    ['Zarmia Arby R. Salazar-Dauba', 'Faculty'],
                    ['Jonathan Galing', 'Faculty'],
                    ['Christian Gales', 'Faculty'],
                ],
            ],
            [
                'label' => 'PTCP Department Faculty',
                'parent_id' => $dean->id,
                'members' => [
                    ['Ruby D. Mijares, PhD', 'Faculty'],
                    ['Ostiniano O. Ongsotto, PhD', 'Faculty'],
                    ['Manuel I. Lipata, PhD', 'Faculty'],
                    ['Joseph Orticio, PhD', 'Faculty'],
                    ['Roehl D. Lacbanes, PhD', 'Faculty'],
                    ['Felix C. Laodeño, DALL', 'Faculty'],
                    ['Sanie Porteza, PhD', 'Faculty'],
                    ['Florante Aguilar, PhD', 'Faculty'],
                ],
            ],
        ];

        foreach ($facultyGroups as $facultyGroup) {
            $this->seedGroup(
                $facultyGroup['label'],
                $facultyGroup['members'],
                $facultyGroup['parent_id'],
            );
        }

        $this->seedGroup('Non-Teaching Personnel', [
            ['Glenda A. Mila', 'Secretary'],
            ['Rosalinda Aguilar', 'Bookkeeper'],
            ['Ronnie Managuite', 'Bookkeeper Assistant'],
            ['Evan G. Canoza', 'Property Custodian'],
            ['Annunsacion L. Ubaldo', 'Cashier In-Charge'],
            ['Rhosse Shinne T. Opeña', 'Scholarship In-Charge'],
            ['Romeo Testibia', 'Library In-Charge'],
            ['Niña Lovella Mijares', 'Head Registrar'],
            ['Mae Haedeline Buenavente, LPT', 'Assistant Registrar'],
            ['Ronnie Centino', 'Registrar Clerk'],
            ['Claire C. Abuke, RN', 'School Nurse'],
        ], $dean->id);

        $this->seedGroup('Utility/Watchman', [
            ['Edgar G. Moreno', 'Utility/Watchman'],
            ['Gerry P. Teonesto', 'Utility/Watchman'],
            ['Nelson Jumadiao', 'Utility/Watchman'],
            ['Lorna E. Cabacang', 'Utility/Watchman'],
        ], $dean->id);
    }

    /**
     * @param  list<array{0: string, 1: string}>  $members
     * @return array<string, BoardMember>
     */
    private function seedGroup(string $groupLabel, array $members, ?int $parentId): array
    {
        $seededMembers = [];

        foreach ($members as $sortOrder => [$name, $role]) {
            $seededMembers[$role] = $this->seedMember(
                $name,
                $role,
                $groupLabel,
                $sortOrder,
                $parentId,
            );
        }

        return $seededMembers;
    }

    private function seedMember(
        string $name,
        string $role,
        ?string $groupLabel,
        int $sortOrder,
        ?int $parentId,
    ): BoardMember {
        $member = BoardMember::updateOrCreate(
            [
                'name' => $name,
                'role' => $role,
            ],
            [
                'group_label' => $groupLabel,
                'parent_id' => $parentId,
                'department' => null,
                'sort_order' => $sortOrder,
            ],
        );

        return $member;
    }
}
