
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8;

create database if not exists funkos;
use funkos;

CREATE TABLE funkos (
  id INT(11) NOT NULL AUTO_INCREMENT,
  codigo INT(11) NOT NULL,
  produto VARCHAR(80) NOT NULL,
  descricao VARCHAR(250) NOT NULL,
  data DATE NOT NULL,
  valor DECIMAL(10,2) NOT NULL,
  imagem VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`)
) DEFAULT CHARSET=utf8 AUTO_INCREMENT=6;


INSERT INTO `funkos` (`id`, `codigo`, `produto`, `descricao`, `data`, `valor`, `imagem`) VALUES
(1, 110101, ' Will Byers', 'Will Byers é um dos protagonistas de Stranger Things. Conhecido por sua criatividade e ligação com o Mundo Invertido.', '2025-09-30', 89.90, 'will.png'), 
(2, 110102, ' Eleven', 'Eleven possui poderes psíquicos extraordinários e é uma das personagens mais importantes da série.', '2022-04-27', 99.90, 'eleven.png'), 
(3, 110103, ' Mike Wheeler', 'Mike Wheeler é o líder do grupo de amigos e está sempre disposto a proteger aqueles que ama.', '2022-05-07', 89.90, 'mike.png'), 
(4, 110104, ' Dustin Henderson', 'Dustin Henderson é conhecido por sua inteligência, senso de humor e paixão por tecnologia.', '2022-04-30', 94.90, 'dustin.png'), 
(5, 110105, ' Lucas Sinclair', 'Lucas Sinclair é estratégico, corajoso e sempre pensa antes de agir.', '2022-07-01', 89.90, 'lucas.png'), 
(6, 110106, ' Max Mayfield', 'Max Mayfield é uma skatista destemida que rapidamente se torna parte do grupo.', '2025-10-18', 94.90, 'max.png');