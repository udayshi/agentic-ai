<?php

declare(strict_types=1);

namespace App\Console;

use App\Tooling\ToolChooser;
use App\Tooling\ToolRegistry;
use App\Tooling\ToolValidator;
use Exception;
use InvalidArgumentException;
use RuntimeException;

final class Application
{
    private ToolRegistry $registry;
    private ToolChooser $chooser;
    private ToolValidator $validator;

    public function __construct(ToolRegistry $registry, ToolChooser $chooser, ToolValidator $validator)
    {
        $this->registry = $registry;
        $this->chooser = $chooser;
        $this->validator = $validator;
    }

    public function run(): void
    {
        $tools = $this->registry->tools();

        while (true) {
            $input = readline('> ');
            if ($input === false) {
                break;
            }

            $user_input = trim($input);
            if (in_array(strtolower($user_input), ['exit', 'quit'], true)) {
                break;
            }

            try {
                $tool_choice = $this->chooser->choose($user_input, $tools);
                $tool_name = $tool_choice['tool'] ?? '';
                $args_data = $tool_choice['args'] ?? [];

                $handler = $this->registry->handlerFor($tool_name);
                if ($handler === null) {
                    echo "Error: Tool '{$tool_name}' not found.\n";
                    continue;
                }

                $args_data = is_array($args_data) ? $args_data : [];
                $args_data = $this->validator->validate($tool_name, $args_data);

                $result = call_user_func($handler, $args_data);
                echo json_encode($result, JSON_PRETTY_PRINT) . "\n";
            } catch (InvalidArgumentException $e) {
                echo "Error validating tool arguments: {$e->getMessage()}\n";
            } catch (RuntimeException $e) {
                if (str_starts_with($e->getMessage(), 'Error connecting to Ollama')) {
                    echo $e->getMessage() . "\n";
                    echo "Please make sure Ollama is running and the llama3:8b model is available.\n";
                } else {
                    echo "An error occurred: {$e->getMessage()}\n";
                }
            } catch (Exception $e) {
                echo "An error occurred: {$e->getMessage()}\n";
            }
        }
    }
}
