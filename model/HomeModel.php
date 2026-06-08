<?php
// HomeModel.php - Camada do Modelo (Regras de Negócio e Infraestrutura)

class HomeModel {

 public function getDadosHistoria() {
      return [
'subtitulo' => 'Do amor de Juarez e Celeste para a sua família: uma história de tradição e sabor de verdade.',
'paragrafo_1' => 'A história da Juarez Enlatados começou a ganhar vida em 1924, movida pelo sonho de entregar alimentos saudáveis e saborosos diretamente às mesas brasileiras.',
'paragrafo_2' => 'O que começou com uma produção artesanal e cheia de carinho transformou-se em uma das maiores referências de conservas do país, sem nunca perder a essência familiar.'
        ];
    }

    public function getDadosDiretor() {
        return [
            'frase_destaque' => 'Seu Zézinho: Dedicação que atravessa gerações desde 1983.',
            'texto_1' => 'Nenhum maquinário substitui o olhar de quem conhece nossa essência. Seu Zézinho acompanha cada etapa de perto, garantindo o rigor que nossa marca exige.',
            'texto_2' => 'Com seu carisma e sabedoria, ele lidera nossa equipe de controle de qualidade na fábrica, sendo a nossa maior representação de compromisso e amor pelo que faz.'
        ];
    }
}