<?php
namespace Tests\Unit;
use App\Services\IncidentAssistant;
use PHPUnit\Framework\TestCase;
class AssistantTest extends TestCase {
 public function test_keywords():void{$a=new IncidentAssistant();$this->assertSame('dechets',$a->local('Les déchets débordent de la poubelle.')['category']);$this->assertSame('haute',$a->local('Une inondation constitue un danger.')['priority']);$this->assertSame('autre',$a->local('Un problème non identifié.')['category']);}
}
